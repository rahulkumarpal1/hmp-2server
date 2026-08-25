<?php
// g:/hmp/backend_php/controllers/AppointmentController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AppointmentController {

    // Create Appointment
    public static function createAppointment() {
        AuthMiddleware::authenticate();
        $data = getJsonInput();

        $patientId = $data['patientId'] ?? null;
        $doctorId = $data['doctorId'] ?? null;
        $date = $data['date'] ?? null;
        $time = $data['time'] ?? null;
        $status = $data['status'] ?? 'Scheduled';

        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO `appointments` (`patientId`, `doctorId`, `date`, `time`, `status`) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$patientId, $doctorId, $date, $time, $status]);

        $id = $db->lastInsertId();

        $fetchStmt = $db->prepare("SELECT * FROM `appointments` WHERE `id` = ?");
        $fetchStmt->execute([$id]);
        $appointment = $fetchStmt->fetch();

        sendJson(["success" => true, "data" => $appointment], 201);
    }

    // Get Appointments with Patient and Doctor Join
    public static function getAppointments() {
        $user = AuthMiddleware::authenticate();
        $roles = $user['roles'] ?? [];
        $userId = $user['id'];
        
        $db = Database::getConnection();

        $date = $_GET['date'] ?? null;
        $status = $_GET['status'] ?? null;

        $where = [];
        $params = [];

        // If Consultant, only show their own appointments
        if (in_array("ROLE_CONSULTANT", $roles)) {
            $where[] = "a.`doctorId` = ?";
            $params[] = $userId;
        }

        if ($date) {
            $where[] = "a.`date` = ?";
            $params[] = $date;
        }

        if ($status) {
            $where[] = "a.`status` = ?";
            $params[] = $status;
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $sql = "SELECT 
                    a.*, 
                    p.`patientName`, p.`age`, p.`gender`, p.`tataId`, p.`diagnosis`, p.`department`,
                    u.`name` as doctor_name
                FROM `appointments` a
                LEFT JOIN `patients` p ON a.`patientId` = p.`id`
                LEFT JOIN `users` u ON a.`doctorId` = u.`id`
                $whereClause
                ORDER BY a.`time` ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // Format to match Sequelize nested model output expected by frontend
        $appointments = array_map(function($row) {
            $nameParts = explode(" ", $row['doctor_name'] ?? '');
            $fname = $nameParts[0] ?? '';
            $lname = isset($nameParts[1]) ? implode(" ", array_slice($nameParts, 1)) : '';

            return [
                "id" => (int)$row['id'],
                "patientId" => (int)$row['patientId'],
                "doctorId" => $row['doctorId'] ? (int)$row['doctorId'] : null,
                "date" => $row['date'],
                "time" => $row['time'],
                "status" => $row['status'],
                "createdAt" => $row['createdAt'],
                "updatedAt" => $row['updatedAt'],
                "patient" => [
                    "patientName" => $row['patientName'],
                    "age" => $row['age'],
                    "gender" => $row['gender'],
                    "tataId" => $row['tataId'],
                    "diagnosis" => $row['diagnosis'],
                    "department" => $row['department']
                ],
                "doctor" => [
                    "fname" => $fname,
                    "lname" => $lname
                ]
            ];
        }, $rows);

        sendJson(["success" => true, "data" => $appointments]);
    }

    // Update Appointment Status
    public static function updateAppointmentStatus($id) {
        AuthMiddleware::authenticate();
        $data = getJsonInput();
        $status = $data['status'] ?? null;

        if (!$status) {
            sendJson(["success" => false, "message" => "Status is required"], 400);
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE `appointments` SET `status` = ? WHERE `id` = ?");
        $stmt->execute([$status, $id]);

        $fetchStmt = $db->prepare("SELECT * FROM `appointments` WHERE `id` = ?");
        $fetchStmt->execute([$id]);
        $updatedAppointment = $fetchStmt->fetch();

        if ($updatedAppointment) {
            sendJson(["success" => true, "data" => $updatedAppointment]);
        } else {
            sendJson(["success" => false, "message" => "Appointment not found"], 404);
        }
    }
}
