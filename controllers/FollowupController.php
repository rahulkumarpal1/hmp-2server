<?php
// g:/hmp/backend_php/controllers/FollowupController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class FollowupController {

    // Create Follow Up & Auto-Complete linked appointment & auto-schedule next appointment
    public static function createFollowUp() {
        AuthMiddleware::authenticate();
        $data = getJsonInput();

        $patientId = $data['patientId'] ?? null;
        $doctorId = $data['doctorId'] ?? null;
        $appointmentId = $data['appointmentId'] ?? null;
        $notes = $data['notes'] ?? null;
        $prescription = $data['prescription'] ?? null;
        $nextAppointmentDate = $data['nextAppointmentDate'] ?? null;

        $db = Database::getConnection();

        // 1. Insert follow up
        $stmt = $db->prepare("INSERT INTO `followups` (
            `patientId`, `doctorId`, `appointmentId`, `notes`, `prescription`, `nextAppointmentDate`
        ) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$patientId, $doctorId, $appointmentId, $notes, $prescription, $nextAppointmentDate]);
        $followupId = $db->lastInsertId();

        // 2. Mark existing appointment as Completed if linked
        if ($appointmentId) {
            $upd = $db->prepare("UPDATE `appointments` SET `status` = 'Completed' WHERE `id` = ?");
            $upd->execute([$appointmentId]);
        }

        // 3. Auto create next appointment if requested
        if ($nextAppointmentDate) {
            $nextAppt = $db->prepare("INSERT INTO `appointments` (
                `patientId`, `doctorId`, `date`, `time`, `status`
            ) VALUES (?, ?, ?, '10:00 AM', 'Scheduled')");
            $nextAppt->execute([$patientId, $doctorId, $nextAppointmentDate]);
        }

        $fetchStmt = $db->prepare("SELECT * FROM `followups` WHERE `id` = ?");
        $fetchStmt->execute([$followupId]);
        $followup = $fetchStmt->fetch();

        sendJson(["success" => true, "data" => $followup], 201);
    }

    // Get Patient Follow Ups
    public static function getPatientFollowUps($patientId) {
        AuthMiddleware::authenticate();
        $db = Database::getConnection();

        $sql = "SELECT 
                    f.*, 
                    u.`name` as doctor_name
                FROM `followups` f
                LEFT JOIN `users` u ON f.`doctorId` = u.`id`
                WHERE f.`patientId` = ?
                ORDER BY f.`createdAt` DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$patientId]);
        $rows = $stmt->fetchAll();

        $followups = array_map(function($row) {
            $nameParts = explode(" ", $row['doctor_name'] ?? '');
            $fname = $nameParts[0] ?? '';
            $lname = isset($nameParts[1]) ? implode(" ", array_slice($nameParts, 1)) : '';

            return [
                "id" => (int)$row['id'],
                "patientId" => (int)$row['patientId'],
                "doctorId" => $row['doctorId'] ? (int)$row['doctorId'] : null,
                "appointmentId" => $row['appointmentId'] ? (int)$row['appointmentId'] : null,
                "notes" => $row['notes'],
                "prescription" => $row['prescription'],
                "nextAppointmentDate" => $row['nextAppointmentDate'],
                "createdAt" => $row['createdAt'],
                "updatedAt" => $row['updatedAt'],
                "doctor" => [
                    "fname" => $fname,
                    "lname" => $lname
                ]
            ];
        }, $rows);

        sendJson(["success" => true, "data" => $followups]);
    }
}
