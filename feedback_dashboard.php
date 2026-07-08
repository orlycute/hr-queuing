<?php
require_once 'config.php';

// Get dark mode status
$dark_mode = isset($_SESSION['dark_mode']) ? $_SESSION['dark_mode'] : false;
$dark_class = $dark_mode ? 'dark-mode' : '';

// Get statistics
$stats_sql = "SELECT 
    COUNT(*) as total_feedback,
    COALESCE(AVG(rating), 0) as avg_rating,
    COUNT(CASE WHEN rating >= 4 THEN 1 END) as positive_feedback,
    COUNT(CASE WHEN rating <= 2 THEN 1 END) as negative_feedback,
    COUNT(CASE WHEN would_recommend = 'Yes' THEN 1 END) as recommend_count,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_feedback,
    COUNT(CASE WHEN status = 'responded' THEN 1 END) as responded_feedback
    FROM feedback";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Get rating distribution
$distribution_sql = "SELECT rating, COUNT(*) as count FROM feedback GROUP BY rating ORDER BY rating DESC";
$distribution_result = $conn->query($distribution_sql);

// Get recent feedback
$recent_sql = "SELECT * FROM feedback ORDER BY created_at DESC LIMIT 10";
$recent_result = $conn->query($recent_sql);

// Get service type performance
$service_sql = "SELECT service_type, 
                COUNT(*) as total,
                AVG(rating) as avg_rating 
                FROM feedback 
                GROUP BY service_type 
                ORDER BY avg_rating DESC";
$service_result = $conn->query($service_sql);

// Get satisfaction levels
$satisfaction_sql = "SELECT 
    satisfaction_level,
    COUNT(*) as total
    FROM feedback 
    GROUP BY satisfaction_level 
    ORDER BY total DESC";
$satisfaction_result = $conn->query($satisfaction_sql);

// Get monthly trends
$trend_sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as count,
                AVG(rating) as avg_rating
                FROM feedback 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month DESC";
$trend_result = $conn->query($trend_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-primary: #f0f2f5;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --text-primary: #1a1a2e;
            --text-secondary: #6c757d;
            --border-color: #dee2e6;
            --shadow-color: rgba(0,0,0,0.08);
            --accent-color: #764ba2;
        }

        .dark-mode {
            --bg-primary: #0d1117;
            --bg-secondary: #161b22;
            --bg-card: #1c2333;
            --text-primary: #e6edf3;
            --text-secondary: #8b949e;
            --border-color: #30363d;
            --shadow-color: rgba(0,0,0,0.4);
            --accent-color: #8b5cf6;
        }

        * { transition: all 0.3s ease; }
        
        body {
            background: var(--bg-primary);
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-primary);
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .dark-mode .dashboard-header {
            background: linear-gradient(135deg, #1a1a35 0%, #0d1117 100%);
        }
        
        .stat-card {
            background: var(--bg-card);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px var(--shadow-color);
            transition: transform 0.3s;
            height: 100%;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon { font-size: 40px; margin-bottom: 10px; }
        .stat-number { font-size: 32px; font-weight: bold; }
        .stat-label { color: var(--text-secondary); font-size: 14px; }
        
        .feedback-item {
            border-left: 4px solid #764ba2;
            margin-bottom: 15px;
            padding: 15px;
            background: var(--bg-card);
            border-radius: 10px;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }
        
        .chart-container {
            background: var(--bg-card);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px var(--shadow-color);
            border: 1px solid var(--border-color);
        }
        
        .badge-rating {
            font-size: 14px;
            padding: 8px 15px;
        }
        
        .service-card {
            background: var(--bg-card);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid var(--border-color);
        }
        
        .progress-bar-custom {
            height: 8px;
            border-radius: 10px;
        }
        
        .dark-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background: var(--bg-card);
            border: 2px solid var(--border-color);
            border-radius: 50px;
            padding: 10px 20px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px var(--shadow-color);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .dark-toggle:hover { transform: scale(1.05); }
        .dark-toggle i { font-size: 18px; }
        
        .btn-back-main {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        .btn-back-main:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        @media (max-width: 768px) {
            .dashboard-header { padding: 20px; }
            .stat-number { font-size: 24px; }
        }
    </style>
</head>
<body class="<?php echo $dark_class; ?>">
    <!-- Dark Mode Toggle -->
    <div class="dark-toggle" onclick="toggleDarkMode()">
        <i class="fas <?php echo $dark_mode ? 'fa-sun' : 'fa-moon'; ?>"></i>
        <span><?php echo $dark_mode ? 'Light Mode' : 'Dark Mode'; ?></span>
    </div>

    <div class="container-fluid">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-chart-line"></i> Feedback Dashboard</h1>
                    <p>HR Service Performance Analytics</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="index.php" class="btn-back-main">
                        <i class="fas fa-arrow-left"></i> Back to Queue
                    </a>
                    <button onclick="window.print()" class="btn-back-main ms-2">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon"><i class="fas fa-comments" style="color: #764ba2;"></i></div>
                    <div class="stat-number"><?php echo $stats['total_feedback'] ?? 0; ?></div>
                    <div class="stat-label">Total Feedback</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon"><i class="fas fa-star" style="color: #ffc107;"></i></div>
                    <div class="stat-number"><?php echo number_format($stats['avg_rating'] ?? 0, 1); ?></div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon"><i class="fas fa-smile" style="color: #28a745;"></i></div>
                    <div class="stat-number"><?php echo $stats['positive_feedback'] ?? 0; ?></div>
                    <div class="stat-label">Positive Feedback</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon"><i class="fas fa-thumbs-up" style="color: #17a2b8;"></i></div>
                    <div class="stat-number"><?php echo $stats['recommend_count'] ?? 0; ?></div>
                    <div class="stat-label">Would Recommend</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Rating Distribution Chart -->
            <div class="col-md-6">
                <div class="chart-container">
                    <h5><i class="fas fa-chart-bar"></i> Rating Distribution</h5>
                    <canvas id="ratingChart"></canvas>
                </div>
            </div>

            <!-- Satisfaction Levels -->
            <div class="col-md-6">
                <div class="chart-container">
                    <h5><i class="fas fa-smile"></i> Satisfaction Levels</h5>
                    <div id="satisfactionLevels">
                        <?php while($row = $satisfaction_result->fetch_assoc()): ?>
                            <div class="service-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><strong><?php echo htmlspecialchars($row['satisfaction_level']); ?></strong></span>
                                    <span class="badge bg-primary"><?php echo $row['total']; ?></span>
                                </div>
                                <div class="progress mt-2 progress-bar-custom">
                                    <?php 
                                    $total = $stats['total_feedback'] ?? 1;
                                    $percentage = ($row['total'] / $total) * 100;
                                    ?>
                                    <div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: linear-gradient(90deg, #667eea, #764ba2);"></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Performance -->
        <div class="row">
            <div class="col-12">
                <div class="chart-container">
                    <h5><i class="fas fa-building"></i> Service Type Performance</h5>
                    <?php while($service = $service_result->fetch_assoc()): ?>
                        <div class="service-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><strong><?php echo htmlspecialchars($service['service_type']); ?></strong></span>
                                <span>
                                    <span class="badge bg-primary"><?php echo number_format($service['avg_rating'], 1); ?> ⭐</span>
                                    <span class="badge bg-secondary"><?php echo $service['total']; ?> reviews</span>
                                </span>
                            </div>
                            <div class="progress mt-2 progress-bar-custom">
                                <div class="progress-bar" style="width: <?php echo ($service['avg_rating'] / 5) * 100; ?>%; background: linear-gradient(90deg, #667eea, #764ba2);"></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- Recent Feedback -->
        <div class="row">
            <div class="col-12">
                <div class="chart-container">
                    <h5><i class="fas fa-clock"></i> Recent Feedback</h5>
                    <?php if($recent_result->num_rows > 0): ?>
                        <?php while($feedback = $recent_result->fetch_assoc()): ?>
                            <div class="feedback-item">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong><?php echo htmlspecialchars($feedback['ticket_number']); ?></strong>
                                        <br>
                                        <span class="text-muted"><?php echo htmlspecialchars($feedback['service_type']); ?></span>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="badge badge-rating" style="background: <?php 
                                            echo $feedback['rating'] >= 4 ? '#28a745' : ($feedback['rating'] >= 3 ? '#ffc107' : '#dc3545'); 
                                        ?>; color: white;">
                                            <?php echo str_repeat('⭐', $feedback['rating']); ?>
                                        </span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="text-muted">"<?php echo htmlspecialchars(substr($feedback['feedback_text'], 0, 100)) . '...'; ?>"</span>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <span class="text-muted"><?php echo date('M d, Y h:i A', strtotime($feedback['created_at'])); ?></span>
                                        <br>
                                        <?php if($feedback['client_name']): ?>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($feedback['client_name']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center text-muted">No feedback submitted yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleDarkMode() {
            window.location.href = '?toggle_dark=1';
        }

        // Rating Distribution Chart
        const ratingCtx = document.getElementById('ratingChart').getContext('2d');
        const ratingData = <?php 
            $data = [];
            while($row = $distribution_result->fetch_assoc()) {
                $data[$row['rating']] = $row['count'];
            }
            echo json_encode($data);
        ?>;
        
        new Chart(ratingCtx, {
            type: 'bar',
            data: {
                labels: ['5 ⭐', '4 ⭐', '3 ⭐', '2 ⭐', '1 ⭐'],
                datasets: [{
                    label: 'Number of Ratings',
                    data: [
                        ratingData[5] || 0,
                        ratingData[4] || 0,
                        ratingData[3] || 0,
                        ratingData[2] || 0,
                        ratingData[1] || 0
                    ],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)',
                        'rgba(23, 162, 184, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(255, 193, 7, 0.5)',
                        'rgba(220, 53, 69, 0.7)'
                    ],
                    borderColor: [
                        '#28a745',
                        '#17a2b8',
                        '#ffc107',
                        '#ffc107',
                        '#dc3545'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>