<?php
// g:/hmp/backend_php/middleware/AuthMiddleware.php

require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/response.php';

class AuthMiddleware {
    public static function authenticate() {
        $token = null;

        // Check x-access-token header
        if (isset($_SERVER['HTTP_X_ACCESS_TOKEN'])) {
            $token = $_SERVER['HTTP_X_ACCESS_TOKEN'];
        } 
        // Check Authorization header
        else if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
            if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                $token = $matches[1];
            }
        }
        // Check cookie
        else if (isset($_COOKIE['access_token'])) {
            $token = $_COOKIE['access_token'];
        }

        if (!$token) {
            sendJson(["status" => false, "message" => "No token provided!"], 403);
        }

        $decoded = JWT::decode($token);

        if (!$decoded) {
            sendJson(["status" => false, "message" => "Unauthorized!"], 401);
        }

        return $decoded;
    }
}
