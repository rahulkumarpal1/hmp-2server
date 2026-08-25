<?php
// g:/hmp/backend_php/controllers/AuthController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AuthController {
    
    // Check Email & Generate OTP
    public static function checkEmail() {
        $data = getJsonInput();
        $email = trim($data['email'] ?? '');

        if (!$email) {
            sendJson(["status" => false, "message" => "Email is required"], 400);
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM `users` WHERE `email` = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $otp = sprintf("%04d", rand(1000, 9999));
            $expiresAt = date("Y-m-d H:i:s", strtotime("+5 minutes"));

            $update = $db->prepare("UPDATE `users` SET `otp` = ?, `otp_expires_at` = ?, `otp_resend_count` = 0, `otp_last_sent_at` = NOW() WHERE `id` = ?");
            $update->execute([$otp, $expiresAt, $user['id']]);

            $message = $user['status'] ? "OTP sent for login" : "OTP sent to complete signup";

            sendJson([
                "status" => true,
                "message" => $message,
                "debug_otp" => $otp
            ]);
        }

        sendJson([
            "status" => true,
            "flow" => "NEW_SIGNUP",
            "message" => "Email not registered"
        ]);
    }

    // Start Signup (Name + Phone + Email)
    public static function startSignup() {
        $data = getJsonInput();
        $email = trim($data['email'] ?? '');
        $name = trim($data['name'] ?? '');
        $phone = trim($data['phone'] ?? '');

        if (!$email || !$name || !$phone) {
            sendJson(["status" => false, "message" => "All fields are required"], 400);
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM `users` WHERE `email` = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $otp = sprintf("%04d", rand(1000, 9999));
        $expiresAt = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        if (!$user) {
            $ins = $db->prepare("INSERT INTO `users` (`name`, `email`, `phone`, `otp`, `otp_expires_at`, `otp_resend_count`, `otp_last_sent_at`, `status`) VALUES (?, ?, ?, ?, ?, 0, NOW(), 1)");
            $ins->execute([$name, $email, $phone, $otp, $expiresAt]);
            $userId = $db->lastInsertId();

            $roleStmt = $db->prepare("INSERT INTO `user_roles` (`userId`, `roleId`) VALUES (?, 3)");
            $roleStmt->execute([$userId]);
        } else {
            $upd = $db->prepare("UPDATE `users` SET `name` = ?, `phone` = ?, `otp` = ?, `otp_expires_at` = ?, `otp_resend_count` = 0, `otp_last_sent_at` = NOW() WHERE `id` = ?");
            $upd->execute([$name, $phone, $otp, $expiresAt, $user['id']]);
        }

        sendJson([
            "status" => true,
            "message" => "OTP sent for signup",
            "debug_otp" => $otp
        ]);
    }

    // Verify OTP & Auto Login
    public static function verifyOtp() {
        $data = getJsonInput();
        $email = trim($data['email'] ?? '');
        $otp = trim($data['otp'] ?? '');

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM `users` WHERE `email` = ? AND `otp` = ? AND `otp_expires_at` > NOW()");
        $stmt->execute([$email, $otp]);
        $user = $stmt->fetch();

        if (!$user) {
            sendJson(["status" => false, "message" => "Invalid or expired OTP"], 400);
        }

        $upd = $db->prepare("UPDATE `users` SET `otp` = NULL, `otp_expires_at` = NULL, `otp_resend_count` = 0, `otp_last_sent_at` = NULL, `status` = 1 WHERE `id` = ?");
        $upd->execute([$user['id']]);

        $token = JWT::encode(["id" => $user['id'], "email" => $user['email']]);

        setcookie("access_token", $token, [
            'expires' => time() + (7 * 24 * 60 * 60),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        sendJson([
            "status" => true,
            "message" => "Login successful",
            "accessToken" => $token,
            "user" => [
                "id" => $user['id'],
                "email" => $user['email'],
                "name" => $user['name'],
                "phone" => $user['phone']
            ]
        ]);
    }

    // Sign In with Password or Auto Sign-in
    public static function signIn() {
        $data = getJsonInput();
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');

        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM `users` WHERE `email` = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            sendJson(["status" => false, "message" => "Invalid username or password."], 422);
        }

        // Check password in passwords table if provided
        if ($password) {
            $passStmt = $db->prepare("SELECT * FROM `passwords` WHERE `user_id` = ? AND `is_active` = 1 LIMIT 1");
            $passStmt->execute([$user['id']]);
            $passRow = $passStmt->fetch();

            if ($passRow) {
                $isMatch = password_verify($password, $passRow['password']) || $passRow['password'] === $password;
                if (!$isMatch) {
                    sendJson(["status" => false, "message" => "Invalid username or password."], 422);
                }
            }
        }

        // Fetch user roles
        $rolesStmt = $db->prepare("SELECT r.name FROM `roles` r JOIN `user_roles` ur ON r.id = ur.roleId WHERE ur.userId = ?");
        $rolesStmt->execute([$user['id']]);
        $roles = $rolesStmt->fetchAll(PDO::FETCH_COLUMN);

        $authorities = array_map(function($r) { return "ROLE_" . strtoupper($r); }, $roles);
        if (empty($authorities)) {
            $authorities = ["ROLE_CUSTOMER"];
        }

        $token = JWT::encode(["id" => $user['id'], "email" => $user['email'], "roles" => $authorities]);

        sendJson([
            "status" => true,
            "userData" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email'],
                "roles" => $authorities
            ],
            "accessToken" => $token
        ]);
    }

    // Logout
    public static function logout() {
        setcookie("access_token", "", time() - 3600, "/");
        sendJson(["status" => true, "message" => "Logged out successfully"]);
    }

    // Current User
    public static function getCurrentUser() {
        $auth = AuthMiddleware::authenticate();
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT `id`, `email`, `name`, `phone`, `createdAt` FROM `users` WHERE `id` = ?");
        $stmt->execute([$auth['id']]);
        $user = $stmt->fetch();

        if (!$user) {
            sendJson(["status" => false, "message" => "User not found"], 404);
        }

        sendJson(["status" => true, "user" => $user]);
    }
}
