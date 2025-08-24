<?php
/**
 * Logout API Endpoint
 * Handles user logout requests
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../auth/Auth.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Initialize authentication
    $auth = new Auth();
    
    // Perform logout
    $result = $auth->logout();
    
    if ($result['success']) {
        // Logout successful
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Logout successful',
            'redirect' => 'login.html'
        ]);
    } else {
        // Logout failed
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $result['message']
        ]);
    }

} catch (Exception $e) {
    error_log("Logout API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An internal server error occurred'
    ]);
}
?>


