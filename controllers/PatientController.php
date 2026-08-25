<?php
// g:/hmp/backend_php/controllers/PatientController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class PatientController {

    // Create Patient
    public static function createPatient() {
        $user = AuthMiddleware::authenticate();
        $registeredBy = $user['id'] ?? null;
        $data = getJsonInput();

        $patientName = $data['patientName'] ?? null;
        $gender = $data['gender'] ?? null;
        $age = $data['age'] ?? null;
        $mobile = $data['mobile'] ?? null;
        $address = $data['address'] ?? null;
        $city = $data['city'] ?? null;
        $state = $data['state'] ?? null;
        $country = $data['country'] ?? null;
        $tataId = $data['tataId'] ?? null;
        $opdType = $data['opdType'] ?? null;
        $opdNo = $data['opdNo'] ?? null;
        $department = $data['department'] ?? null;
        $consultant = $data['consultant'] ?? null;
        $consultantId = $data['consultantId'] ?? null;
        $diagnosis = $data['diagnosis'] ?? null;
        $diseaseStage = $data['diseaseStage'] ?? null;
        $protocol = $data['protocol'] ?? null;
        $suitableForClinicalTrial = $data['suitableForClinicalTrial'] ?? null;
        $status = $data['status'] ?? 'registered';
        $extractedText = $data['extractedText'] ?? null;

        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO `patients` (
            `patientName`, `gender`, `age`, `mobile`, `address`, `city`, `state`, `country`,
            `tataId`, `opdType`, `opdNo`, `department`, `consultant`, `consultantId`, `diagnosis`, `diseaseStage`,
            `protocol`, `suitableForClinicalTrial`, `status`, `extractedText`, `registeredBy`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $patientName, $gender, $age, $mobile, $address, $city, $state, $country,
            $tataId, $opdType, $opdNo, $department, $consultant, $consultantId, $diagnosis, $diseaseStage,
            $protocol, $suitableForClinicalTrial, $status, $extractedText, $registeredBy
        ]);

        $id = $db->lastInsertId();

        // Create appointment if scheduled during registration
        $appointmentDate = $data['appointmentDate'] ?? null;
        $appointmentTime = $data['appointmentTime'] ?? null;

        if ($appointmentDate || $appointmentTime) {
            $appStmt = $db->prepare("INSERT INTO `appointments` (`patientId`, `doctorId`, `date`, `time`, `status`) VALUES (?, ?, ?, ?, 'Scheduled')");
            $appStmt->execute([$id, $consultantId, $appointmentDate, $appointmentTime]);
        }

        $sql = "SELECT p.*, c.name as consultantName, u.name as registeredByName 
                FROM `patients` p 
                LEFT JOIN `users` c ON p.consultantId = c.id 
                LEFT JOIN `users` u ON p.registeredBy = u.id 
                WHERE p.`id` = ?";
        $patientStmt = $db->prepare($sql);
        $patientStmt->execute([$id]);
        $patient = $patientStmt->fetch();

        if ($patient) {
            $appStmt = $db->prepare("SELECT a.*, u.name as doctorName FROM `appointments` a LEFT JOIN `users` u ON a.doctorId = u.id WHERE a.`patientId` = ? ORDER BY a.`date` DESC, a.`time` DESC");
            $appStmt->execute([$id]);
            $patient['appointments'] = $appStmt->fetchAll();
        }

        sendJson(["success" => true, "data" => $patient], 201);
    }

    // Update Patient
    public static function updatePatient($id) {
        AuthMiddleware::authenticate();
        $data = getJsonInput();

        if (empty($data)) {
            sendJson(["success" => false, "message" => "No fields to update"], 400);
        }

        $db = Database::getConnection();

        $allowedColumns = [
            'patientName', 'gender', 'age', 'mobile', 'address', 'city', 'state', 'country',
            'tataId', 'opdType', 'opdNo', 'department', 'consultant', 'diagnosis', 'diseaseStage',
            'protocol', 'suitableForClinicalTrial', 'status', 'extractedText'
        ];

        $fields = [];
        $params = [];
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedColumns)) {
                $fields[] = "`$key` = ?";
                $params[] = $value;
            }
        }

        if (empty($fields)) {
            sendJson(["success" => false, "message" => "No valid fields to update"], 400);
        }

        $params[] = $id;

        $sql = "UPDATE `patients` SET " . implode(", ", $fields) . " WHERE `id` = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $patientStmt = $db->prepare("SELECT * FROM `patients` WHERE `id` = ?");
        $patientStmt->execute([$id]);
        $updatedPatient = $patientStmt->fetch();

        if ($updatedPatient) {
            sendJson(["success" => true, "data" => $updatedPatient]);
        } else {
            sendJson(["success" => false, "message" => "Patient not found"], 404);
        }
    }

    // Get All Patients (with pagination)
    public static function getAllPatients() {
        $user = AuthMiddleware::authenticate();
        $userId = $user['id'];
        $roles = $user['roles'] ?? [];
        
        $db = Database::getConnection();

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50; // default 50 to not break existing frontend that doesn't pass limit
        $offset = ($page - 1) * $limit;

        $baseQuery = "SELECT p.*, c.name as consultantName, u.name as registeredByName, 
                             (SELECT `date` FROM `appointments` WHERE `patientId` = p.`id` ORDER BY `id` DESC LIMIT 1) as scheduledDate
                      FROM `patients` p 
                      LEFT JOIN `users` c ON p.consultantId = c.id 
                      LEFT JOIN `users` u ON p.registeredBy = u.id";
        $countQuery = "SELECT COUNT(*) as total FROM `patients` p";
        
        $whereClause = "";
        $params = [];

        if (in_array("ROLE_SUPER_ADMIN", $roles)) {
            // Super Admin: All patients
            $whereClause = "";
        } else if (in_array("ROLE_CONSULTANT", $roles)) {
            // Consultant: Only their assigned patients
            $whereClause = "WHERE p.consultantId = ?";
            $params[] = $userId;
        } else if (in_array("ROLE_STAFF", $roles) || in_array("ROLE_ADMIN", $roles)) {
            // Staff: Own patients + patients registered by their Residents
            $whereClause = "WHERE p.registeredBy = ? OR p.registeredBy IN (SELECT id FROM users WHERE supervisorId = ?)";
            $params[] = $userId;
            $params[] = $userId;
        } else {
            // Resident/Others: Only own patients
            $whereClause = "WHERE p.registeredBy = ?";
            $params[] = $userId;
        }

        // Get total count
        $stmtCount = $db->prepare("$countQuery $whereClause");
        $stmtCount->execute($params);
        $total = $stmtCount->fetch()['total'];

        // Get paginated data
        $sql = "$baseQuery $whereClause ORDER BY p.`createdAt` DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $patients = $stmt->fetchAll();

        sendJson([
            "success" => true,
            "data" => $patients,
            "pagination" => [
                "total" => $total,
                "page" => $page,
                "limit" => $limit,
                "totalPages" => ceil($total / $limit)
            ]
        ]);
    }

    // Get Patient By ID
    public static function getPatientById($id) {
        AuthMiddleware::authenticate();
        $db = Database::getConnection();

        $sql = "SELECT p.*, c.name as consultantName, u.name as registeredByName 
                FROM `patients` p 
                LEFT JOIN `users` c ON p.consultantId = c.id 
                LEFT JOIN `users` u ON p.registeredBy = u.id 
                WHERE p.`id` = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        $patient = $stmt->fetch();

        if ($patient) {
            $appStmt = $db->prepare("SELECT a.*, u.name as doctorName FROM `appointments` a LEFT JOIN `users` u ON a.doctorId = u.id WHERE a.`patientId` = ? ORDER BY a.`date` DESC, a.`time` DESC");
            $appStmt->execute([$id]);
            $patient['appointments'] = $appStmt->fetchAll();

            sendJson(["success" => true, "data" => $patient]);
        } else {
            sendJson(["success" => false, "message" => "Patient not found"], 404);
        }
    }
}
