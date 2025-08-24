<?php
/**
 * Session Check API Endpoint
 * Verifies if user session is still valid
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../auth/Auth.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Initialize authentication
    $auth = new Auth();
    
    // Check if user is authenticated
    if ($auth->isAuthenticated()) {
        // Get current user data
        $user = $auth->getCurrentUser();
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'authenticated' => true,
            'user' => $user
        ]);
    } else {
        // User not authenticated
        http_response_code(401);
        echo json_encode([
            'success' => true,
            'authenticated' => false,
            'message' => 'Session expired or invalid'
        ]);
    }

} catch (Exception $e) {
    error_log("Session check API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An internal server error occurred'
    ]);
}
?>


