<?php
require_once 'config.php';
session_start();

header('Content-Type: application/json');

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $feedback_id = $_POST['feedback_id'] ?? 0;
    $admin_response = $_POST['admin_response'] ?? '';
    
    if ($feedback_id == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid feedback ID'
        ]);
        exit;
    }
    
    if (empty($admin_response)) {
        echo json_encode([
            'success' => false,
            'message' => 'Response cannot be empty'
        ]);
        exit;
    }
    
    $sql = "UPDATE feedback 
            SET admin_response = ?, status = 'responded', responded_at = NOW() 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $admin_response, $feedback_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Response saved successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to save response: ' . $conn->error
        ]);
    }
}
?>