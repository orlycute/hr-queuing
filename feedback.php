<?php
require_once 'config.php';

// Get ticket number from URL
$ticket = isset($_GET['ticket']) ? $_GET['ticket'] : '';

// Fetch ticket details if provided
$ticket_details = null;
if ($ticket) {
    $sql = "SELECT q.*, s.service_name, c.counter_number, c.assigned_official 
            FROM queue_tickets q 
            LEFT JOIN service_types s ON q.service_type = s.service_name 
            LEFT JOIN counters c ON q.counter_id = c.id 
            WHERE q.ticket_number = ? AND q.status = 'completed'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ticket);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $ticket_details = $result->fetch_assoc();
    }
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ticket_number = $_POST['ticket_number'] ?? '';
    $service_type = $_POST['service_type'] ?? '';
    $assigned_official = $_POST['assigned_official'] ?? '';
    $client_name = $_POST['client_name'] ?? '';
    $rating = $_POST['rating'] ?? 0;
    $satisfaction_level = $_POST['satisfaction_level'] ?? '';
    $feedback_text = $_POST['feedback_text'] ?? '';
    $concerns = $_POST['concerns'] ?? '';
    $suggestion = $_POST['suggestion'] ?? '';
    $would_recommend = $_POST['would_recommend'] ?? '';
    $counter_number = $_POST['counter_number'] ?? '';
    $staff_name = $_POST['staff_name'] ?? '';
    
    // Validate
    $errors = [];
    if ($rating < 1 || $rating > 5) $errors[] = "Please provide a rating.";
    if (empty($feedback_text)) $errors[] = "Please provide your feedback.";
    
    if (empty($errors)) {
        $sql = "INSERT INTO feedback (ticket_number, service_type, assigned_official, client_name, rating, 
                satisfaction_level, feedback_text, concerns, suggestion, would_recommend, 
                counter_number, staff_name) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssisssssss", $ticket_number, $service_type, $assigned_official, $client_name, 
                         $rating, $satisfaction_level, $feedback_text, $concerns, 
                         $suggestion, $would_recommend, $counter_number, $staff_name);
        
        if ($stmt->execute()) {
            // Update analytics
            updateAnalytics($conn, $rating);
            // Redirect to employee.php after successful submission
            header('Location: employee.php');
            exit;
        } else {
            $error = "Failed to submit feedback. Please try again.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}

function updateAnalytics($conn, $rating) {
    $check_sql = "SHOW TABLES LIKE 'feedback_analytics'";
    $check_result = $conn->query($check_sql);
    if ($check_result->num_rows == 0) {
        $create_sql = "CREATE TABLE IF NOT EXISTS feedback_analytics (
            id INT PRIMARY KEY AUTO_INCREMENT,
            metric_name VARCHAR(50) NOT NULL,
            metric_value DECIMAL(10,2),
            recorded_date DATE DEFAULT CURRENT_DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->query($create_sql);
    }
    
    $sql = "INSERT INTO feedback_analytics (metric_name, metric_value, recorded_date) 
            VALUES ('average_rating', (SELECT AVG(rating) FROM feedback), CURDATE())
            ON DUPLICATE KEY UPDATE metric_value = (SELECT AVG(rating) FROM feedback)";
    $conn->query($sql);
    
    $sql = "INSERT INTO feedback_analytics (metric_name, metric_value, recorded_date) 
            VALUES ('total_feedback', (SELECT COUNT(*) FROM feedback), CURDATE())
            ON DUPLICATE KEY UPDATE metric_value = (SELECT COUNT(*) FROM feedback)";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Feedback Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .feedback-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #764ba2;
            font-weight: bold;
        }
        .header p {
            color: #666;
        }
        .rating-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 10px;
        }
        .rating-stars input {
            display: none;
        }
        .rating-stars label {
            font-size: 40px;
            color: #ddd;
            cursor: pointer;
            transition: all 0.3s;
        }
        .rating-stars label:hover,
        .rating-stars label:hover ~ label,
        .rating-stars input:checked ~ label {
            color: #ffc107;
        }
        .rating-stars input:checked ~ label {
            color: #ffc107;
        }
        .rating-text {
            font-size: 20px;
            font-weight: bold;
            margin-top: 10px;
            color: #764ba2;
        }
        .satisfaction-buttons .btn {
            margin: 5px;
            padding: 10px 25px;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .satisfaction-buttons .btn:hover {
            transform: scale(1.05);
        }
        .btn-selected {
            border: 3px solid #764ba2 !important;
            background: #f0e6ff !important;
        }
        .emoji-rating {
            font-size: 30px;
            display: block;
        }
        .form-control:focus {
            border-color: #764ba2;
            box-shadow: 0 0 0 0.2rem rgba(118, 75, 162, 0.25);
        }
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 15px 40px;
            font-size: 18px;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.4);
        }
        .ticket-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .feedback-emoji {
            font-size: 60px;
            text-align: center;
            margin: 20px 0;
        }
        .success-animation {
            animation: successPop 0.5s ease;
        }
        @keyframes successPop {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .required-star {
            color: red;
        }
        .official-badge {
            background: #764ba2;
            color: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .btn-skip {
            border-radius: 50px;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.3s;
            border: 2px solid #6c757d;
            color: #6c757d;
            background: transparent;
        }
        .btn-skip:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: #6c757d;
            color: white;
        }
        .btn-back {
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="feedback-container">
        <?php if (isset($success) && $success): ?>
            <div class="text-center success-animation">
                <div class="feedback-emoji">🎉</div>
                <h2 class="text-success">Thank You for Your Feedback!</h2>
                <p class="text-muted">Your feedback helps us improve our HR services.</p>
                <div class="mt-4">
                    <a href="employee.php" class="btn btn-primary btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Employee Dashboard
                    </a>
                    <a href="feedback_dashboard.php" class="btn btn-success btn-back">
                        <i class="fas fa-chart-line"></i> View Dashboard
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="header">
                <h1><i class="fas fa-heart" style="color: #ff6b6b;"></i> HR Feedback Form</h1>
                <p>Help us serve you better by sharing your experience</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($ticket_details): ?>
                <div class="ticket-info">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Ticket:</strong> <?php echo htmlspecialchars($ticket_details['ticket_number']); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Service:</strong> <?php echo htmlspecialchars($ticket_details['service_name']); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Counter:</strong> <?php echo htmlspecialchars($ticket_details['counter_number'] ?? 'N/A'); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Assigned To:</strong> 
                            <span class="official-badge"><?php echo htmlspecialchars($ticket_details['assigned_official'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="col-md-12">
                            <strong>Date:</strong> <?php echo date('F d, Y h:i A', strtotime($ticket_details['created_at'])); ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="feedbackForm">
                <?php if ($ticket_details): ?>
                    <input type="hidden" name="ticket_number" value="<?php echo htmlspecialchars($ticket_details['ticket_number']); ?>">
                    <input type="hidden" name="service_type" value="<?php echo htmlspecialchars($ticket_details['service_name']); ?>">
                    <input type="hidden" name="assigned_official" value="<?php echo htmlspecialchars($ticket_details['assigned_official']); ?>">
                    <input type="hidden" name="counter_number" value="<?php echo htmlspecialchars($ticket_details['counter_number'] ?? ''); ?>">
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label">Ticket Number <span class="required-star">*</span></label>
                        <input type="text" name="ticket_number" class="form-control" required placeholder="e.g., A-001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Type <span class="required-star">*</span></label>
                        <select name="service_type" class="form-select" required>
                            <option value="">Select Service</option>
                            <?php
                            $sql = "SELECT service_name, assigned_official FROM service_types WHERE is_active = 1 ORDER BY service_name";
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['service_name']}'>{$row['service_name']} (Assigned: {$row['assigned_official']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Counter Number</label>
                        <input type="text" name="counter_number" class="form-control" placeholder="e.g., 1">
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Your Name <span class="required-star">*</span></label>
                    <input type="text" name="client_name" class="form-control" required 
                           value="<?php echo htmlspecialchars($ticket_details['client_name'] ?? ''); ?>" 
                           placeholder="Enter your name">
                </div>

                <!-- Rating Section -->
                <div class="mb-4 text-center">
                    <label class="form-label fw-bold">How would you rate our service? <span class="required-star">*</span></label>
                    <div class="rating-stars">
                        <input type="radio" name="rating" id="star5" value="5" required>
                        <label for="star5" title="Excellent"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="star4" value="4">
                        <label for="star4" title="Very Good"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="star3" value="3">
                        <label for="star3" title="Good"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="star2" value="2">
                        <label for="star2" title="Fair"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="star1" value="1">
                        <label for="star1" title="Poor"><i class="fas fa-star"></i></label>
                    </div>
                    <div class="rating-text" id="ratingText">Select a rating</div>
                </div>

                <!-- Satisfaction Level -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Overall Satisfaction <span class="required-star">*</span></label>
                    <div class="satisfaction-buttons text-center" id="satisfactionButtons">
                        <button type="button" class="btn btn-outline-success" data-value="Very Satisfied">
                            <span class="emoji-rating">😊</span> Very Satisfied
                        </button>
                        <button type="button" class="btn btn-outline-success" data-value="Satisfied">
                            <span class="emoji-rating">😄</span> Satisfied
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-value="Neutral">
                            <span class="emoji-rating">😐</span> Neutral
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-value="Dissatisfied">
                            <span class="emoji-rating">😔</span> Dissatisfied
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-value="Very Dissatisfied">
                            <span class="emoji-rating">😠</span> Very Dissatisfied
                        </button>
                    </div>
                    <input type="hidden" name="satisfaction_level" id="satisfactionLevel" required>
                </div>

                <!-- Would Recommend -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Would you recommend our HR services to others? <span class="required-star">*</span></label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="would_recommend" id="recommendYes" value="Yes" required>
                        <label class="btn btn-outline-success" for="recommendYes">✅ Yes</label>
                        
                        <input type="radio" class="btn-check" name="would_recommend" id="recommendMaybe" value="Maybe">
                        <label class="btn btn-outline-warning" for="recommendMaybe">🤔 Maybe</label>
                        
                        <input type="radio" class="btn-check" name="would_recommend" id="recommendNo" value="No">
                        <label class="btn btn-outline-danger" for="recommendNo">❌ No</label>
                    </div>
                </div>

                <!-- Feedback Text -->
                <div class="mb-3">
                    <label class="form-label">Your Feedback <span class="required-star">*</span></label>
                    <textarea name="feedback_text" class="form-control" rows="4" required 
                              placeholder="Share your experience with us..."></textarea>
                </div>

                <!-- Concerns -->
                <div class="mb-3">
                    <label class="form-label">Any Concerns or Issues?</label>
                    <textarea name="concerns" class="form-control" rows="3" 
                              placeholder="Please let us know if you encountered any issues..."></textarea>
                </div>

                <!-- Suggestions -->
                <div class="mb-3">
                    <label class="form-label">Suggestions for Improvement</label>
                    <textarea name="suggestion" class="form-control" rows="3" 
                              placeholder="How can we improve our HR services?..."></textarea>
                </div>

                <!-- Staff Name -->
                <div class="mb-3">
                    <label class="form-label">Staff Member Who Assisted You (Optional)</label>
                    <input type="text" name="staff_name" class="form-control" 
                           placeholder="Enter staff name if you remember">
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Feedback
                    </button>
                    <a href="employee.php" class="btn btn-skip ms-2">
                        <i class="fas fa-times"></i> Skip
                    </a>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Rating stars
        const ratingTexts = {
            1: '😔 Poor - We need to improve',
            2: '😕 Fair - Room for improvement',
            3: '😊 Good - Satisfactory service',
            4: '😄 Very Good - Great service',
            5: '🌟 Excellent - Outstanding service!'
        };

        $('input[name="rating"]').on('change', function() {
            const rating = $(this).val();
            $('#ratingText').text(ratingTexts[rating]);
        });

        // Satisfaction buttons
        $('#satisfactionButtons .btn').on('click', function() {
            $('#satisfactionButtons .btn').removeClass('btn-selected');
            $(this).addClass('btn-selected');
            $('#satisfactionLevel').val($(this).data('value'));
        });

        // Form validation
        $('#feedbackForm').on('submit', function(e) {
            const rating = $('input[name="rating"]:checked').val();
            const satisfaction = $('#satisfactionLevel').val();
            const feedback = $('textarea[name="feedback_text"]').val();
            
            if (!rating) {
                e.preventDefault();
                alert('Please select a rating.');
                return false;
            }
            
            if (!satisfaction) {
                e.preventDefault();
                alert('Please select your satisfaction level.');
                return false;
            }
            
            if (!feedback.trim()) {
                e.preventDefault();
                alert('Please provide your feedback.');
                return false;
            }
        });

        $(document).ready(function() {
            if ($('input[name="client_name"]').val() === '') {
                $('input[name="client_name"]').focus();
            }
        });

        $('.rating-stars label').on('mouseenter', function() {
            $(this).css('transform', 'scale(1.2)');
        }).on('mouseleave', function() {
            $(this).css('transform', 'scale(1)');
        });
    </script>
</body>
</html>