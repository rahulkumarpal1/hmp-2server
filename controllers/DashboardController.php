<?php
// g:/hmp/backend_php/controllers/DashboardController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class DashboardController {

    public static function getSuperAdminMetrics() {
        $user = AuthMiddleware::authenticate();
        $roles = $user['roles'] ?? [];
        
        if (!in_array("ROLE_SUPER_ADMIN", $roles)) {
            sendJson(["success" => false, "message" => "Unauthorized access"], 403);
        }

        $db = Database::getConnection();
        
        // 1. Total Patients
        $stmt = $db->query("SELECT COUNT(*) as count FROM patients");
        $totalPatients = $stmt->fetch()['count'];

        // 2. Today's Appointments
        $stmt = $db->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(date) = CURDATE()");
        $appointmentsToday = $stmt->fetch()['count'];

        // 3. Missed Appointments
        $stmt = $db->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'Missed'");
        $missedAppointments = $stmt->fetch()['count'];

        // 4. Staff Activity (Registrations Today)
        $stmt = $db->query("
            SELECT u.id, u.name, r.name as role, COUNT(p.id) as registrations
            FROM users u
            JOIN user_roles ur ON u.id = ur.userId
            JOIN roles r ON ur.roleId = r.id
            LEFT JOIN patients p ON p.registeredBy = u.id AND DATE(p.createdAt) = CURDATE()
            WHERE r.name IN ('Staff', 'Resident', 'Navigator')
            GROUP BY u.id
            ORDER BY registrations DESC
        ");
        $staffActivity = $stmt->fetchAll();

        // 5. Consultant Load (Total Assigned Patients)
        $stmt = $db->query("
            SELECT u.id, u.name, COUNT(p.id) as assigned_patients
            FROM users u
            JOIN user_roles ur ON u.id = ur.userId
            JOIN roles r ON ur.roleId = r.id
            LEFT JOIN patients p ON p.consultantId = u.id
            WHERE r.name = 'Consultant'
            GROUP BY u.id
            ORDER BY assigned_patients DESC
        ");
        $consultantLoad = $stmt->fetchAll();

        // 6. Recent Registrations (Last 10)
        $stmt = $db->query("
            SELECT p.id, p.tataId, p.patientName, p.age, p.gender, p.department, p.createdAt,
                   u1.name as registeredByName, u2.name as consultantName
            FROM patients p
            LEFT JOIN users u1 ON p.registeredBy = u1.id
            LEFT JOIN users u2 ON p.consultantId = u2.id
            ORDER BY p.createdAt DESC
            LIMIT 10
        ");
        $recentRegistrations = $stmt->fetchAll();

        sendJson([
            "success" => true,
            "data" => [
                "totalPatients" => $totalPatients,
                "appointmentsToday" => $appointmentsToday,
                "missedAppointments" => $missedAppointments,
                "staffActivity" => $staffActivity,
                "consultantLoad" => $consultantLoad,
                "recentRegistrations" => $recentRegistrations
            ]
        ]);
    }
}
