<?php
require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $auth = isset($_SESSION['admin']) && $_SESSION['admin'] === true;
    jsonResponse(array('auth' => $auth));
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $password = isset($input['password']) ? $input['password'] : '';
    
    $data = getData();
    $storedHash = isset($data['settings']['admin_password']) ? $data['settings']['admin_password'] : '';
    
    if (password_verify($password, $storedHash)) {
        $_SESSION['admin'] = true;
        jsonResponse(array('success' => true));
    } else {
        errorResponse('Неверный пароль', 401);
    }
}

if ($method === 'DELETE') {
    session_destroy();
    jsonResponse(array('success' => true));
}
?>