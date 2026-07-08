<?php
require_once 'config.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $counter_id = $_POST['counter_id'] ?? 0;
    
    if($counter_id == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid counter'
        ]);
        exit;
    }
    
    // Get current serving ticket
    $sql = "SELECT id, ticket_number, client_name, service_type FROM queue_tickets 
            WHERE counter_id = ? AND status IN ('calling', 'serving') 
            ORDER BY created_at DESC LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $counter_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $ticket = $result->fetch_assoc();
        $ticket_number = $ticket['ticket_number'];
        $client_name = $ticket['client_name'];
        $service_type = $ticket['service_type'];
        
        // Update ticket status to completed
        $sql = "UPDATE queue_tickets 
                SET status = 'completed', completed_at = NOW() 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $ticket['id']);
        
        if($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'ticket_number' => $ticket_number,
                'client_name' => $client_name,
                'service_type' => $service_type,
                'message' => 'Service completed for ticket ' . $ticket_number,
                'show_feedback' => true,
                'feedback_url' => 'feedback.php?ticket=' . $ticket_number
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to complete service'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No active service to complete'
        ]);
    }
}
?>