<?php
require_once 'config.php';

$sql = "SELECT q.*, c.counter_number, c.assigned_official, s.service_name 
        FROM queue_tickets q 
        LEFT JOIN counters c ON q.counter_id = c.id 
        LEFT JOIN service_types s ON q.service_type = s.service_name 
        WHERE q.status = 'serving' 
        ORDER BY q.created_at DESC LIMIT 5";

$result = $conn->query($sql);

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div class='counter-status border-bottom pb-2 mb-2'>";
        echo "<strong>Counter {$row['counter_number']}:</strong> ";
        echo "<span class='now-serving'>{$row['ticket_number']}</span>";
        echo "<br><span>{$row['service_name']}</span>";
        echo "<br><small class='text-muted'>Assigned to: <strong>{$row['assigned_official']}</strong></small>";
        if($row['client_name'] && $row['client_name'] != 'Walk-in') {
            echo " <span class='badge bg-secondary'>Client: {$row['client_name']}</span>";
        }
        echo "</div>";
    }
} else {
    echo "<p class='text-muted text-center py-4'><i class='fas fa-hourglass-half'></i> No one is currently being served</p>";
}
?>