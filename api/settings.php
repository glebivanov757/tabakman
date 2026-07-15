<?php
require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = getData();

if ($method === 'GET') {
    $settings = $data['settings'];
    unset($settings['admin_password']);
    jsonResponse($settings);
}

if ($method === 'PUT') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    foreach ($input as $key => $value) {
        if ($key !== 'admin_password') {
            $data['settings'][$key] = $value;
        }
    }
    saveData($data);
    jsonResponse(array('success' => true));
}
?>