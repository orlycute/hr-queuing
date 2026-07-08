<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $sql = "SELECT * FROM feedback WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $feedback = $result->fetch_assoc();
        ?>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Ticket Number:</strong> <?php echo htmlspecialchars($feedback['ticket_number']); ?></p>
                    <p><strong>Service Type:</strong> <?php echo htmlspecialchars($feedback['service_type']); ?></p>
                    <p><strong>Assigned Official:</strong> <?php echo htmlspecialchars($feedback['assigned_official'] ?? 'N/A'); ?></p>
                    <p><strong>Client Name:</strong> <?php echo htmlspecialchars($feedback['client_name'] ?? 'Anonymous'); ?></p>
                    <p><strong>Counter:</strong> <?php echo htmlspecialchars($feedback['counter_number'] ?? 'N/A'); ?></p>
                    <p><strong>Staff:</strong> <?php echo htmlspecialchars($feedback['staff_name'] ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Rating:</strong> <?php echo str_repeat('⭐', $feedback['rating']); ?></p>
                    <p><strong>Satisfaction:</strong> <?php echo htmlspecialchars($feedback['satisfaction_level']); ?></p>
                    <p><strong>Would Recommend:</strong> <?php echo htmlspecialchars($feedback['would_recommend']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?php echo $feedback['status'] == 'pending' ? 'warning' : ($feedback['status'] == 'read' ? 'info' : 'success'); ?>">
                            <?php echo ucfirst($feedback['status']); ?>
                        </span>
                    </p>
                    <p><strong>Date:</strong> <?php echo date('F d, Y h:i A', strtotime($feedback['created_at'])); ?></p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-12">
                    <h6><strong>Feedback:</strong></h6>
                    <p class="p-3 bg-light rounded"><?php echo nl2br(htmlspecialchars($feedback['feedback_text'])); ?></p>
                    
                    <?php if (!empty($feedback['concerns'])): ?>
                        <h6><strong>Concerns:</strong></h6>
                        <p class="p-3 bg-light rounded"><?php echo nl2br(htmlspecialchars($feedback['concerns'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($feedback['suggestion'])): ?>
                        <h6><strong>Suggestions:</strong></h6>
                        <p class="p-3 bg-light rounded"><?php echo nl2br(htmlspecialchars($feedback['suggestion'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($feedback['admin_response'])): ?>
                        <h6><strong>Admin Response:</strong></h6>
                        <p class="p-3 bg-success text-white rounded"><?php echo nl2br(htmlspecialchars($feedback['admin_response'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo "<p class='text-center text-muted'>Feedback not found</p>";
    }
} else {
    echo "<p class='text-center text-muted'>Invalid feedback ID</p>";
}
?>