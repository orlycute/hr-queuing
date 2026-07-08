<?php
require_once 'config.php';

// Get dark mode status
$dark_mode = isset($_SESSION['dark_mode']) ? $_SESSION['dark_mode'] : false;
$dark_class = $dark_mode ? 'dark-mode' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee - HR Queuing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
            background: #f0f2f5;
            color: #1a1a2e;
            transition: all 0.4s ease;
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
            --table-stripe: #1c2333;
            --table-hover: #2d3348;
            --badge-bg: #1a4a6b;
            --badge-text: #e6edf3;
            --card-header-bg: #161b22;
            --input-bg: #2d3348;
            --input-text: #e6edf3;
            --alert-secondary-bg: #2d3348;
            --alert-secondary-text: #e6edf3;
        }

        :root {
            --bg-primary: #f0f2f5;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --text-primary: #1a1a2e;
            --text-secondary: #6c757d;
            --border-color: #dee2e6;
            --shadow-color: rgba(0,0,0,0.08);
            --accent-color: #764ba2;
            --table-stripe: #f8f9fa;
            --table-hover: #e9ecef;
            --badge-bg: #0dcaf0;
            --badge-text: #000;
            --card-header-bg: #f8f9fa;
            --input-bg: #ffffff;
            --input-text: #1a1a2e;
            --alert-secondary-bg: #f8f9fa;
            --alert-secondary-text: #1a1a2e;
        }

        body {
            background: var(--bg-primary);
            color: var(--text-primary);
        }

        .bg-animated {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        .dark-mode .bg-animated {
            background: linear-gradient(135deg, #0d1117 0%, #161b22 50%, #1c2333 100%);
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .main-container {
            background: var(--bg-secondary);
            border-radius: 20px;
            padding: 30px;
            margin-top: 20px;
            box-shadow: 0 20px 60px var(--shadow-color);
            position: relative;
            z-index: 1;
            border: 1px solid var(--border-color);
        }

        .header-section {
            text-align: center;
            padding: 10px 0 20px 0;
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }

        .dark-mode .header-title {
            background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-subtitle {
            font-size: 1rem;
            color: var(--text-secondary);
            letter-spacing: 2px;
        }

        .header-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 18px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 6px;
        }

        .counter-box {
            background: var(--bg-card);
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 5px 15px var(--shadow-color);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .counter-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px var(--shadow-color);
        }

        .counter-box .counter-header {
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .counter-box .counter-header h4 {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        .counter-box .official-name {
            color: var(--accent-color);
            font-weight: 700;
            font-size: 0.95rem;
        }

        .counter-box .counter-title {
            color: var(--text-secondary);
            font-size: 0.75rem;
            font-weight: 500;
        }

        .counter-box .service-count {
            font-size: 0.7rem;
            color: var(--text-secondary);
        }

        .counter-box .alert {
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .counter-box .alert-secondary {
            background: var(--alert-secondary-bg);
            color: var(--alert-secondary-text);
            border-color: var(--border-color);
        }

        .counter-box .alert-success {
            background-color: #d1fae5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .dark-mode .counter-box .alert-success {
            background-color: #1a3a2a;
            border-color: #2d5a4a;
            color: #6ee7b7;
        }

        .counter-8-highlight {
            border-color: #ef4444 !important;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
        }

        .dark-mode .counter-8-highlight {
            background: linear-gradient(135deg, #2d1a1a 0%, #1a0e0e 100%);
            border-color: #ef4444 !important;
        }

        .counter-8-highlight .counter-header {
            border-bottom-color: #ef4444 !important;
        }

        .counter-8-highlight .official-name {
            color: #ef4444 !important;
        }

        .new-badge {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 8px;
            padding: 2px 8px;
            border-radius: 50px;
            margin-left: 6px;
            animation: pulse-badge 1.5s infinite;
            font-weight: 700;
            text-transform: uppercase;
        }

        @keyframes pulse-badge {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }

        .feedback-section {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 18px;
            padding: 20px 25px;
            margin-top: 20px;
        }

        .dark-mode .feedback-section {
            background: linear-gradient(135deg, #1c2333 0%, #2d1b4e 100%);
            border: 1px solid var(--border-color);
        }

        .feedback-section h4 {
            color: var(--text-primary);
        }

        .feedback-section p {
            color: var(--text-secondary);
        }

        .feedback-btn {
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
        }

        .feedback-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .queue-table {
            max-height: 400px;
            overflow-y: auto;
        }

        .queue-table::-webkit-scrollbar {
            width: 8px;
        }

        .queue-table::-webkit-scrollbar-track {
            background: var(--bg-primary);
            border-radius: 10px;
        }

        .queue-table::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 10px;
        }

        .queue-table .table {
            margin-bottom: 0;
            color: var(--text-primary) !important;
            background: var(--bg-card) !important;
            border-collapse: collapse;
        }

        .queue-table .table thead th {
            background: var(--bg-secondary) !important;
            color: var(--text-secondary) !important;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-color) !important;
            position: sticky;
            top: 0;
            z-index: 10;
            padding: 12px 10px;
        }

        .queue-table .table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid var(--border-color) !important;
            background: var(--bg-card) !important;
        }

        .queue-table .table tbody tr:hover {
            background: var(--table-hover) !important;
        }

        .queue-table .table tbody td {
            padding: 10px 10px;
            color: var(--text-primary) !important;
            vertical-align: middle;
        }

        .queue-table .table tbody tr:nth-child(even) {
            background: var(--table-stripe) !important;
        }

        .queue-table .table tbody tr:nth-child(even):hover {
            background: var(--table-hover) !important;
        }

        .queue-table .table strong {
            color: var(--text-primary) !important;
        }

        .queue-table .table .text-muted {
            color: var(--text-secondary) !important;
        }

        .queue-table .badge {
            font-size: 0.75rem;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .queue-table .badge.bg-info {
            background: #0dcaf0 !important;
            color: #000 !important;
        }

        .dark-mode .queue-table .badge.bg-info {
            background: #1a4a6b !important;
            color: #e6edf3 !important;
        }

        .card {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .card-header {
            background: var(--card-header-bg) !important;
            border-bottom: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .card-body {
            background: var(--bg-card) !important;
            color: var(--text-primary) !important;
        }

        .serving-ticket {
            font-size: 24px;
            font-weight: 800;
            color: #10b981 !important;
        }

        .dark-toggle {
            position: fixed;
            bottom: 20px;
            left: 20px;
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

        .dark-toggle:hover {
            transform: scale(1.05);
        }

        .dark-toggle i {
            font-size: 18px;
        }

        .btn-group .btn {
            border-radius: 8px !important;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 6px 12px;
        }

        .status-waiting { color: #f59e0b; font-weight: 600; }
        .status-calling { color: #3b82f6; font-weight: 600; animation: blink 1s infinite; }
        .status-serving { color: #10b981; font-weight: 600; }
        .status-completed { color: #6b7280; font-weight: 600; }

        .dark-mode .status-waiting { color: #fbbf24; }
        .dark-mode .status-calling { color: #60a5fa; }
        .dark-mode .status-serving { color: #34d399; }
        .dark-mode .status-completed { color: #9ca3af; }

        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.4; }
            100% { opacity: 1; }
        }

        @media (max-width: 768px) {
            .main-container { padding: 15px; }
            .header-title { font-size: 1.5rem; }
            .dark-toggle { bottom: 10px; left: 10px; padding: 8px 14px; font-size: 0.75rem; }
            .queue-table .table thead th { font-size: 0.65rem; padding: 8px 5px; }
            .queue-table .table tbody td { padding: 8px 5px; font-size: 0.85rem; }
            .counter-box { margin-bottom: 15px; }
        }

        @media (max-width: 576px) {
            .header-title { font-size: 1.2rem; }
            .feedback-section { padding: 15px; }
            .feedback-btn { padding: 8px 18px; font-size: 0.8rem; }
        }
    </style>
</head>
<body class="<?php echo $dark_class; ?>">
    <div class="bg-animated"></div>

    <!-- Dark Mode Toggle -->
    <div class="dark-toggle" onclick="toggleDarkMode()">
        <i class="fas <?php echo $dark_mode ? 'fa-sun' : 'fa-moon'; ?>"></i>
        <span><?php echo $dark_mode ? 'Light Mode' : 'Dark Mode'; ?></span>
    </div>

    <div class="container">
        <div class="main-container">
            <!-- HEADER -->
            <div class="header-section">
                <h1 class="header-title">Human Resource Management Office</h1>
                <p class="header-subtitle"><i class="fas fa-users-cog"></i> Employee Dashboard</p>
                <span class="header-badge"><i class="fas fa-check-circle"></i> Serving with Excellence</span>
            </div>

            <!-- COUNTERS 1-8 -->
            <div class="row">
                <?php
                $sql = "SELECT * FROM counters WHERE is_active = 1 ORDER BY id";
                $result = $conn->query($sql);
                while($counter = $result->fetch_assoc()) {
                    $count_sql = "SELECT COUNT(*) as service_count FROM service_types WHERE counter_id = {$counter['id']} AND is_active = 1";
                    $count_result = $conn->query($count_sql);
                    $service_count = $count_result->fetch_assoc()['service_count'];
                    
                    $is_new = ($counter['counter_number'] == '8');
                    $box_class = $is_new ? 'counter-box counter-8-highlight' : 'counter-box';
                    ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                        <div class="<?php echo $box_class; ?>">
                            <div class="counter-header">
                                <h4>
                                    Counter <?php echo $counter['counter_number']; ?>
                                    <?php if($is_new): ?>
                                        <span class="new-badge">NEW</span>
                                    <?php endif; ?>
                                </h4>
                                <div>
                                    <div class="official-name">
                                        <i class="fas fa-user-tie"></i> <?php echo $counter['assigned_official']; ?>
                                    </div>
                                    <div class="counter-title"><?php echo $counter['assigned_title']; ?></div>
                                    <div class="service-count"><i class="fas fa-tasks"></i> <?php echo $service_count; ?> services</div>
                                </div>
                            </div>
                            <div id="counterStatus<?php echo $counter['id']; ?>">
                                <?php
                                $sql2 = "SELECT q.*, s.service_name 
                                        FROM queue_tickets q 
                                        LEFT JOIN service_types s ON q.service_type = s.service_name 
                                        WHERE q.counter_id = {$counter['id']} 
                                        AND q.status IN ('calling', 'serving') 
                                        ORDER BY q.created_at DESC LIMIT 1";
                                $result2 = $conn->query($sql2);
                                if($result2->num_rows > 0) {
                                    $serving = $result2->fetch_assoc();
                                    echo "<div class='alert alert-success'>";
                                    echo "Serving: <strong class='serving-ticket'>{$serving['ticket_number']}</strong><br>";
                                    echo "<small>{$serving['service_name']}</small>";
                                    echo "</div>";
                                } else {
                                    echo "<div class='alert alert-secondary'>Ready</div>";
                                }
                                ?>
                            </div>
                            <div class="btn-group w-100">
                                <button onclick="callNext(<?php echo $counter['id']; ?>)" class="btn btn-primary btn-sm">
                                    <i class="fas fa-arrow-right"></i> Call Next
                                </button>
                                <button onclick="completeService(<?php echo $counter['id']; ?>)" class="btn btn-success btn-sm">
                                    <i class="fas fa-check"></i> Complete
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>

            <!-- FEEDBACK SECTION - Employee Only (Dashboard) -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="feedback-section">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4><i class="fas fa-chart-bar" style="color: #f59e0b;"></i> Feedback Analytics</h4>
                                <p class="mb-0">Monitor client feedback and satisfaction ratings.</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="feedback_dashboard.php" class="btn btn-success feedback-btn">
                                    <i class="fas fa-chart-line"></i> View Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUEUE LIST -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-list"></i> Waiting Queue</h5>
                            <button onclick="refreshQueue()" class="btn btn-sm btn-secondary">
                                <i class="fas fa-sync"></i> Refresh
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="queue-table" id="queueList">
                                <?php include 'get_queue.php'; ?>
                            </div>
                        </div>
                    </div>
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

        function callNext(counterId) {
            $.ajax({
                url: 'call_next.php',
                method: 'POST',
                data: { counter_id: counterId },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        refreshAll();
                        alert('Ticket ' + response.ticket_number + ' called to Counter');
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Error calling next client. Please try again.');
                }
            });
        }

        function completeService(counterId) {
            if(confirm('Complete current service?')) {
                $.ajax({
                    url: 'complete_service.php',
                    method: 'POST',
                    data: { counter_id: counterId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            refreshAll();
                            if(confirm('Service completed! Would you like to ask for feedback?')) {
                                window.location.href = 'feedback.php?ticket=' + response.ticket_number;
                            } else {
                                alert('Service completed successfully!');
                            }
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('Error completing service. Please try again.');
                    }
                });
            }
        }

        function refreshQueue() {
            $.ajax({
                url: 'get_queue.php',
                success: function(data) {
                    $('#queueList').html(data);
                }
            });
        }

        function refreshCounterStatus() {
            <?php
            $sql = "SELECT id FROM counters WHERE is_active = 1";
            $result = $conn->query($sql);
            while($row = $result->fetch_assoc()) {
                echo "$.ajax({
                    url: 'get_single_counter_status.php',
                    data: { counter_id: " . $row['id'] . " },
                    success: function(data) {
                        $('#counterStatus" . $row['id'] . "').html(data);
                    }
                });";
            }
            ?>
        }

        function refreshAll() {
            refreshQueue();
            refreshCounterStatus();
        }

        setInterval(refreshQueue, 10000);
        setInterval(refreshCounterStatus, 10000);
    </script>
</body>
</html>