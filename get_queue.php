<?php
require_once 'config.php';

$sql = "SELECT q.*, s.service_name, c.counter_number, c.assigned_official 
        FROM queue_tickets q 
        LEFT JOIN service_types s ON q.service_type = s.service_name 
        LEFT JOIN counters c ON q.counter_id = c.id 
        WHERE q.status = 'waiting' 
        ORDER BY q.priority DESC, q.created_at ASC 
        LIMIT 20";

$result = $conn->query($sql);

if($result->num_rows > 0) {
    echo "<table class='table table-hover'>";
    echo "<thead><tr><th>#</th><th>Ticket</th><th>Service</th><th>Assigned To</th><th>Client</th><th>Time</th></tr></thead>";
    echo "<tbody>";
    $count = 1;
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$count}</td>";
        echo "<td><strong>{$row['ticket_number']}</strong></td>";
        echo "<td>{$row['service_name']}</td>";
        echo "<td><span class='badge bg-info assigned-badge'>{$row['assigned_official']}</span></td>";
        echo "<td>{$row['client_name']}</td>";
        echo "<td>" . date('h:i A', strtotime($row['created_at'])) . "</td>";
        echo "</tr>";
        $count++;
    }
    echo "</tbody></table>";
} else {
    echo "<p class='text-muted text-center py-3'><i class='fas fa-hourglass-half'></i> No clients waiting</p>";
}
?>