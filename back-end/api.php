<?php
// Basic settings
header('Content-Type: application/json');

// Include cache file
require_once 'cache.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// POST - Create new data
if ($method == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (!$input || !isset($input['key']) || !isset($input['value']) || !isset($input['ttl'])) {
        http_response_code(400);
        echo json_encode(['error' => 'You must send key, value, and ttl in the body']);
        exit;
    }
    
    $key = $input['key'];
    $value = $input['value'];
    $ttl = $input['ttl'];
    
    setCache($key, $value, $ttl);
    
    echo json_encode([
        'message' => "$key has been saved with the value $value"
    ]);
}

// GET - Retrieve data
elseif ($method == 'GET') {
    // In GET, data comes from Params not Body
    if (!isset($_GET['key'])) {
        http_response_code(400);
        echo json_encode(['error' => 'You must send key in the URL like: api.php?key=username']);
        exit;
    }
    
    $key = $_GET['key'];
    $value = getCache($key);
    
    if ($value !== null) {
        echo json_encode([
            'key' => $key,
            'value' => $value
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Key not found']);
    }
}

// PUT - Update data
elseif ($method == 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['key']) || !isset($input['value']) || !isset($input['ttl'])) {
        http_response_code(400);
        echo json_encode(['error' => 'You must send key, value, and ttl in the body']);
        exit;
    }
    
    $key = $input['key'];
    $value = $input['value'];
    $ttl = $input['ttl'];
    
    if (!hasCache($key)) {
        http_response_code(404);
        echo json_encode(['error' => 'Key not found for update']);
        exit;
    }
    
    setCache($key, $value, $ttl);
    
    echo json_encode([
        'message' => "$key has been updated to $value"
    ]);
}

// DELETE - Delete data
elseif ($method == 'DELETE') {
    // In DELETE, data comes from Params
    if (!isset($_GET['key'])) {
        http_response_code(400);
        echo json_encode(['error' => 'You must send key in the URL like: api.php?key=username']);
        exit;
    }
    
    $key = $_GET['key'];
    
    if (deleteCache($key)) {
        echo json_encode([
            'message' => "$key has been deleted"
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Key not found for deletion']);
    }
}

// Unsupported method
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
