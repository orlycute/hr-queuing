<?php
require_once 'config.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_type_id = $_POST['service_type'] ?? 1;
    $client_name = $_POST['client_name'] ?? 'Walk-in';
    
    // Get service details
    $sql = "SELECT * FROM service_types WHERE id = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $service_type_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid service type'
        ]);
        exit;
    }
    
    $service = $result->fetch_assoc();
    
    // Get today's count
    $sql = "SELECT COUNT(*) as count FROM queue_tickets WHERE DATE(created_at) = CURDATE()";
    $result = $conn->query($sql);
    $count = $result->fetch_assoc()['count'] + 1;
    
    // Generate ticket number
    $ticket_number = $service['prefix'] . '-' . date('d') . str_pad($count, 3, '0', STR_PAD_LEFT);
    
    // Insert ticket
    $sql = "INSERT INTO queue_tickets (ticket_number, service_type, client_name, priority) 
            VALUES (?, ?, ?, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $ticket_number, $service['service_name'], $client_name);
    
    if($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'ticket_number' => $ticket_number,
            'message' => 'Ticket generated successfully! Your number is ' . $ticket_number
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to generate ticket: ' . $conn->error
        ]);
    }
}
?>