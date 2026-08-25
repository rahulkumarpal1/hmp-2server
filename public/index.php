<?php
// g:/hmp/backend_php/public/index.php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../models/Schema.php';

// Handle CORS
handleCors();

// Auto-initialize MySQL tables on startup
// Schema::initTables();

// Parse request URI and Method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Normalize URI (remove query string if present)
$requestUri = '/' . ltrim($requestUri, '/');

// Include Controllers
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PatientController.php';
require_once __DIR__ . '/../controllers/AppointmentController.php';
require_once __DIR__ . '/../controllers/FollowupController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';

// Route Definitions
if ($method === 'POST' && ($requestUri === '/api/auth/check-email' || $requestUri === '/api/auth/check-email/')) {
    AuthController::checkEmail();
}
elseif ($method === 'POST' && ($requestUri === '/api/auth/start-signup' || $requestUri === '/api/auth/start-signup/')) {
    AuthController::startSignup();
}
elseif ($method === 'POST' && ($requestUri === '/api/auth/verify-otp' || $requestUri === '/api/auth/verify-otp/')) {
    AuthController::verifyOtp();
}
elseif ($method === 'POST' && ($requestUri === '/api/auth/sign-in' || $requestUri === '/api/auth/sign-in/')) {
    AuthController::signIn();
}
elseif ($method === 'POST' && ($requestUri === '/api/auth/logout' || $requestUri === '/api/auth/logout/')) {
    AuthController::logout();
}
elseif ($method === 'GET' && ($requestUri === '/api/auth/me' || $requestUri === '/api/auth/me/')) {
    AuthController::getCurrentUser();
}
// Dashboard Routes
elseif ($method === 'GET' && ($requestUri === '/api/dashboard/superadmin' || $requestUri === '/api/dashboard/superadmin/')) {
    DashboardController::getSuperAdminMetrics();
}
// Patients Routes
elseif ($method === 'POST' && ($requestUri === '/api/patients' || $requestUri === '/api/patients/')) {
    PatientController::createPatient();
}
elseif ($method === 'GET' && ($requestUri === '/api/patients' || $requestUri === '/api/patients/')) {
    PatientController::getAllPatients();
}
elseif ($method === 'GET' && preg_match('#^/api/patients/(\d+)$#', $requestUri, $matches)) {
    PatientController::getPatientById($matches[1]);
}
elseif (($method === 'PATCH' || $method === 'PUT') && preg_match('#^/api/patients/(\d+)$#', $requestUri, $matches)) {
    PatientController::updatePatient($matches[1]);
}
// Appointments Routes
elseif ($method === 'POST' && ($requestUri === '/api/appointments' || $requestUri === '/api/appointments/')) {
    AppointmentController::createAppointment();
}
elseif ($method === 'GET' && ($requestUri === '/api/appointments' || $requestUri === '/api/appointments/')) {
    AppointmentController::getAppointments();
}
elseif (($method === 'PATCH' || $method === 'PUT') && preg_match('#^/api/appointments/(\d+)/status$#', $requestUri, $matches)) {
    AppointmentController::updateAppointmentStatus($matches[1]);
}
// Followups Routes
elseif ($method === 'POST' && ($requestUri === '/api/followups' || $requestUri === '/api/followups/')) {
    FollowupController::createFollowUp();
}
elseif ($method === 'GET' && preg_match('#^/api/followups/patient/(\d+)$#', $requestUri, $matches)) {
    FollowupController::getPatientFollowUps($matches[1]);
}
// User Routes
elseif ($method === 'GET' && ($requestUri === '/api/user/all' || $requestUri === '/api/user/all/')) {
    UserController::getAllUsers();
}
elseif ($method === 'GET' && ($requestUri === '/api/user/consultants' || $requestUri === '/api/user/consultants/')) {
    UserController::getConsultants();
}
elseif ($method === 'POST' && ($requestUri === '/api/user' || $requestUri === '/api/user/')) {
    UserController::createUser();
}
elseif (($method === 'PATCH' || $method === 'PUT') && preg_match('#^/api/user/(\d+)$#', $requestUri, $matches)) {
    UserController::updateUser($matches[1]);
}
elseif ($method === 'DELETE' && preg_match('#^/api/user/(\d+)$#', $requestUri, $matches)) {
    UserController::deleteUser($matches[1]);
}
else {
    http_response_code(404);
    echo json_encode(["status" => false, "message" => "Route not found: " . $requestUri]);
}
