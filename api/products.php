<?php
require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = getData();

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $found = null;
        foreach ($data['products'] as $p) {
            if ($p['id'] === $id) {
                $found = $p;
                break;
            }
        }
        jsonResponse($found ? $found : array());
    } else {
        $products = $data['products'];
        if (!isset($_GET['active']) || $_GET['active'] == '1') {
            $activeProducts = array();
            foreach ($products as $p) {
                if ($p['active'] == 1) {
                    $activeProducts[] = $p;
                }
            }
            $products = $activeProducts;
        }
        jsonResponse(array_values($products));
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
    
    $ids = array_column($data['products'], 'id');
    $newId = empty($ids) ? 1 : max($ids) + 1;
    
    $newProduct = array(
        'id' => $newId,
        'name' => $input['name'],
        'description' => isset($input['description']) ? $input['description'] : '',
        'price' => isset($input['price']) ? $input['price'] : null,
        'category_id' => isset($input['category_id']) ? $input['category_id'] : null,
        'image' => isset($input['image']) ? $input['image'] : null,
        'sort_order' => isset($input['sort_order']) ? intval($input['sort_order']) : 0,
        'active' => isset($input['active']) ? intval($input['active']) : 1
    );
    
    $data['products'][] = $newProduct;
    saveData($data);
    jsonResponse(array('success' => true, 'id' => $newId));
}

if ($method === 'PUT') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $found = false;
    
    foreach ($data['products'] as $key => $p) {
        if ($p['id'] == $input['id']) {
            $data['products'][$key]['name'] = $input['name'];
            $data['products'][$key]['description'] = isset($input['description']) ? $input['description'] : '';
            $data['products'][$key]['price'] = isset($input['price']) ? $input['price'] : null;
            $data['products'][$key]['category_id'] = isset($input['category_id']) ? $input['category_id'] : null;
            $data['products'][$key]['image'] = isset($input['image']) ? $input['image'] : null;
            $data['products'][$key]['sort_order'] = isset($input['sort_order']) ? intval($input['sort_order']) : 0;
            $data['products'][$key]['active'] = isset($input['active']) ? intval($input['active']) : 1;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        errorResponse('Product not found', 404);
    }
    
    saveData($data);
    jsonResponse(array('success' => true));
}

if ($method === 'DELETE') {
    if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
        errorResponse('Unauthorized', 401);
    }
    
    $id = intval($_GET['id']);
    $newProducts = array();
    
    foreach ($data['products'] as $p) {
        if ($p['id'] !== $id) {
            $newProducts[] = $p;
        }
    }
    
    $data['products'] = $newProducts;
    saveData($data);
    jsonResponse(array('success' => true));
}
?>