<?php
/**
 * ============================================================
 * FILE: cors.php
 * PURPOSE: Cross-Origin Resource Sharing (CORS) Configuration
 * ============================================================
 * 
 * This file sets HTTP headers that allow the frontend
 * (orangeshop-frontend) to communicate with the backend API
 * across different origins. It permits all origins (*),
 * common HTTP methods (GET, POST, PUT, DELETE, OPTIONS),
 * and handles preflight OPTIONS requests required by browsers
 * before making cross-origin requests.
 * 
 * Included at the top of every API endpoint file.
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>
