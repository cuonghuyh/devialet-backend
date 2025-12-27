<?php

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle CORS first before any output
header("Access-Control-Allow-Origin: https://devialet.vercel.app");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Max-Age: 86400");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Set headers
header('Content-Type: application/json');

// Include routes
require_once __DIR__ . '/../routes/api.php';
