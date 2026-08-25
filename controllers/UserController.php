<?php
// g:/hmp/backend_php/controllers/UserController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class UserController {

    // Get All Users
    public static function getAllUsers() {
        $user = AuthMiddleware::authenticate();
        $roles = $user['roles'] ?? [];
        $userId = $user['id'];
        $db = Database::getConnection();

        if (in_array("ROLE_STAFF", $roles) || in_array("ROLE_ADMIN", $roles)) {
            $sql = "SELECT u.`id`, u.`name`, u.`email`, u.`status`, r.`name` as role,
                           (SELECT COUNT(*) FROM patients p WHERE p.registeredBy = u.id) as patientCount
                    FROM `users` u
                    LEFT JOIN `user_roles` ur ON u.`id` = ur.`userId`
                    LEFT JOIN `roles` r ON ur.`roleId` = r.`id`
                    WHERE u.supervisorId = ?
                    ORDER BY u.`id` DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$userId]);
        } else {
            $sql = "SELECT u.`id`, u.`name`, u.`email`, u.`status`, r.`name` as role, u.supervisorId,
                           (SELECT COUNT(*) FROM patients p WHERE p.registeredBy = u.id) as patientCount
                    FROM `users` u
                    LEFT JOIN `user_roles` ur ON u.`id` = ur.`userId`
                    LEFT JOIN `roles` r ON ur.`roleId` = r.`id`
                    ORDER BY u.`id` DESC";
            $stmt = $db->query($sql);
        }
        
        $users = $stmt->fetchAll();

        // Convert status (1/0) to 'Active'/'Inactive'
        foreach ($users as &$userRow) {
            $userRow['status'] = $userRow['status'] == 1 ? 'Active' : 'Inactive';
        }

        sendJson(["success" => true, "data" => $users]);
    }

    // Get Consultants
    public static function getConsultants() {
        AuthMiddleware::authenticate();
        $db = Database::getConnection();

        $sql = "SELECT u.`id`, u.`name`, u.`email`
                FROM `users` u
                JOIN `user_roles` ur ON u.`id` = ur.`userId`
                JOIN `roles` r ON ur.`roleId` = r.`id`
                WHERE r.`name` = 'Consultant' AND u.`status` = 1
                ORDER BY u.`name` ASC";
        $stmt = $db->query($sql);
        $consultants = $stmt->fetchAll();

        sendJson(["success" => true, "data" => $consultants]);
    }

    // Create User
    public static function createUser() {
        AuthMiddleware::authenticate();
        $db = Database::getConnection();
        $data = getJsonInput();

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');
        $roleName = trim($data['role'] ?? '');
        $supervisorId = isset($data['supervisorId']) && $data['supervisorId'] !== '' ? $data['supervisorId'] : null;
        $status = ($data['status'] ?? 'Active') === 'Active' ? 1 : 0;

        if (!$name || !$email || !$password || !$roleName) {
            sendJson(["status" => false, "message" => "Name, email, password, and role are required."], 400);
        }

        // Get Role ID
        $stmtRole = $db->prepare("SELECT id FROM roles WHERE name = ?");
        $stmtRole->execute([$roleName]);
        $roleRow = $stmtRole->fetch();
        if (!$roleRow) {
            // If role doesn't exist, create it or default to something
            $stmtInsertRole = $db->prepare("INSERT INTO roles (name, createdAt, updatedAt) VALUES (?, NOW(), NOW())");
            $stmtInsertRole->execute([$roleName]);
            $roleId = $db->lastInsertId();
        } else {
            $roleId = $roleRow['id'];
        }

        try {
            $db->beginTransaction();

            // Insert User
            $stmtUser = $db->prepare("INSERT INTO users (name, email, status, supervisorId, createdAt, updatedAt) VALUES (?, ?, ?, ?, NOW(), NOW())");
            $stmtUser->execute([$name, $email, $status, $supervisorId]);
            $userId = $db->lastInsertId();

            // Insert User Role
            $stmtUserRole = $db->prepare("INSERT INTO user_roles (roleId, userId, createdAt, updatedAt) VALUES (?, ?, NOW(), NOW())");
            $stmtUserRole->execute([$roleId, $userId]);

            // Insert Password
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmtPass = $db->prepare("INSERT INTO passwords (user_id, password, is_active, createdAt, updatedAt) VALUES (?, ?, 1, NOW(), NOW())");
            $stmtPass->execute([$userId, $hash]);

            $db->commit();
            sendJson(["success" => true, "message" => "User created successfully"]);
        } catch (Exception $e) {
            $db->rollBack();
            sendJson(["status" => false, "message" => $e->getMessage()], 500);
        }
    }

    // Update User
    public static function updateUser($id) {
        AuthMiddleware::authenticate();
        $db = Database::getConnection();
        $data = getJsonInput();

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');
        $roleName = trim($data['role'] ?? '');
        $supervisorId = isset($data['supervisorId']) && $data['supervisorId'] !== '' ? $data['supervisorId'] : null;
        $status = ($data['status'] ?? 'Active') === 'Active' ? 1 : 0;

        try {
            $db->beginTransaction();

            // Update User
            $stmtUser = $db->prepare("UPDATE users SET name = ?, email = ?, status = ?, supervisorId = ?, updatedAt = NOW() WHERE id = ?");
            $stmtUser->execute([$name, $email, $status, $supervisorId, $id]);

            // Update Role
            if ($roleName) {
                $stmtRole = $db->prepare("SELECT id FROM roles WHERE name = ?");
                $stmtRole->execute([$roleName]);
                $roleRow = $stmtRole->fetch();
                if (!$roleRow) {
                    $stmtInsertRole = $db->prepare("INSERT INTO roles (name, createdAt, updatedAt) VALUES (?, NOW(), NOW())");
                    $stmtInsertRole->execute([$roleName]);
                    $roleId = $db->lastInsertId();
                } else {
                    $roleId = $roleRow['id'];
                }

                // Delete old roles and insert new one
                $db->prepare("DELETE FROM user_roles WHERE userId = ?")->execute([$id]);
                $db->prepare("INSERT INTO user_roles (roleId, userId, createdAt, updatedAt) VALUES (?, ?, NOW(), NOW())")->execute([$roleId, $id]);
            }

            // Update Password
            if ($password) {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                // Deactivate old passwords
                $db->prepare("UPDATE passwords SET is_active = 0 WHERE user_id = ?")->execute([$id]);
                // Insert new password
                $db->prepare("INSERT INTO passwords (user_id, password, is_active, createdAt, updatedAt) VALUES (?, ?, 1, NOW(), NOW())")->execute([$id, $hash]);
            }

            $db->commit();
            sendJson(["success" => true, "message" => "User updated successfully"]);
        } catch (Exception $e) {
            $db->rollBack();
            sendJson(["status" => false, "message" => $e->getMessage()], 500);
        }
    }

    // Delete User
    public static function deleteUser($id) {
        $user = AuthMiddleware::authenticate();
        $roles = $user['roles'] ?? [];
        if (!in_array("ROLE_SUPER_ADMIN", $roles)) {
            sendJson(["success" => false, "message" => "Unauthorized"], 403);
        }

        $db = Database::getConnection();
        try {
            $db->beginTransaction();
            // Delete related records first or use ON DELETE CASCADE in db
            $db->prepare("DELETE FROM user_roles WHERE userId = ?")->execute([$id]);
            $db->prepare("DELETE FROM passwords WHERE user_id = ?")->execute([$id]);
            // Re-assign patients or just keep them (assume no constraint or SET NULL)
            $db->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
            $db->commit();
            sendJson(["success" => true, "message" => "User deleted successfully"]);
        } catch (Exception $e) {
            $db->rollBack();
            sendJson(["success" => false, "message" => $e->getMessage()], 500);
        }
    }
}
