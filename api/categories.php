<?php
require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = getData();

if ($method === 'GET') {
    jsonResponse($data['categories']);
}

if ($method === 'POST') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    if (empty($input['name'])) {
        errorResponse('Name is required');
    }
    
    $ids = array_column($data['categories'], 'id');
    $newId = empty($ids) ? 1 : max($ids) + 1;
    
    $newCategory = array(
        'id' => $newId,
        'name' => $input['name'],
        'icon' => isset($input['icon']) ? $input['icon'] : 'fa-smoking',
        'sort_order' => isset($input['sort_order']) ? intval($input['sort_order']) : 0,
        'active' => isset($input['active']) ? intval($input['active']) : 1
    );
    
    $data['categories'][] = $newCategory;
    saveData($data);
    jsonResponse(array('success' => true, 'id' => $newId));
}

if ($method === 'PUT') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $found = false;
    
    foreach ($data['categories'] as $key => $cat) {
        if ($cat['id'] == $input['id']) {
            $data['categories'][$key]['name'] = $input['name'];
            $data['categories'][$key]['icon'] = isset($input['icon']) ? $input['icon'] : $cat['icon'];
            $data['categories'][$key]['sort_order'] = isset($input['sort_order']) ? intval($input['sort_order']) : $cat['sort_order'];
            $data['categories'][$key]['active'] = isset($input['active']) ? intval($input['active']) : $cat['active'];
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        errorResponse('Category not found', 404);
    }
    
    saveData($data);
    jsonResponse(array('success' => true));
}

if ($method === 'DELETE') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $id = intval($_GET['id']);
    $newCategories = array();
    
    foreach ($data['categories'] as $cat) {
        if ($cat['id'] !== $id) {
            $newCategories[] = $cat;
        }
    }
    
    $data['categories'] = $newCategories;
    saveData($data);
    jsonResponse(array('success' => true));
}
?>
