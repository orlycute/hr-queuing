<?php
require_once 'config.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $counter_id = $_POST['counter_id'] ?? 0;
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get next waiting ticket
        $sql = "SELECT id, ticket_number, service_type FROM queue_tickets 
                WHERE status = 'waiting' 
                ORDER BY priority DESC, created_at ASC LIMIT 1";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            $ticket = $result->fetch_assoc();
            
            // Update ticket status
            $sql = "UPDATE queue_tickets 
                    SET status = 'calling', counter_id = ?, called_at = NOW() 
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $counter_id, $ticket['id']);
            $stmt->execute();
            
            // Wait a moment then change to serving
            $sql = "UPDATE queue_tickets 
                    SET status = 'serving' 
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $ticket['id']);
            $stmt->execute();
            
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'ticket_number' => $ticket['ticket_number'],
                'message' => 'Next client called'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No waiting clients'
            ]);
        }
    } catch(Exception $e) {
        $conn->rollback();
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
}
?>