<?php
require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = getData();

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $found = null;
        foreach ($data['experts'] as $e) {
            if ($e['id'] === $id) {
                $found = $e;
                break;
            }
        }
        jsonResponse($found ? $found : array());
    } else {
        jsonResponse($data['experts']);
    }
}

if ($method === 'POST') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (empty($input['name'])) {
        errorResponse('Name is required');
    }
    
    $ids = array_column($data['experts'], 'id');
    $newId = empty($ids) ? 1 : max($ids) + 1;
    
    $newExpert = array(
        'id' => $newId,
        'name' => $input['name'],
        'role' => isset($input['role']) ? $input['role'] : '',
        'description' => isset($input['description']) ? $input['description'] : '',
        'icon' => isset($input['icon']) ? $input['icon'] : 'fa-user',
        'active' => isset($input['active']) ? intval($input['active']) : 1
    );
    
    $data['experts'][] = $newExpert;
    saveData($data);
    jsonResponse(array('success' => true, 'id' => $newId));
}

if ($method === 'PUT') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $found = false;
    
    foreach ($data['experts'] as $key => $e) {
        if ($e['id'] == $input['id']) {
            $data['experts'][$key]['name'] = $input['name'];
            $data['experts'][$key]['role'] = isset($input['role']) ? $input['role'] : '';
            $data['experts'][$key]['description'] = isset($input['description']) ? $input['description'] : '';
            $data['experts'][$key]['icon'] = isset($input['icon']) ? $input['icon'] : $e['icon'];
            $data['experts'][$key]['active'] = isset($input['active']) ? intval($input['active']) : 1;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        errorResponse('Expert not found', 404);
    }
    
    saveData($data);
    jsonResponse(array('success' => true));
}

if ($method === 'DELETE') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $id = intval($_GET['id']);
    $newExperts = array();
    
    foreach ($data['experts'] as $e) {
        if ($e['id'] !== $id) {
            $newExperts[] = $e;
        }
    }
    
    $data['experts'] = $newExperts;
    saveData($data);
    jsonResponse(array('success' => true));
}
?>