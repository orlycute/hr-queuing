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
    <title>HR Queuing System - Human Resource Management Office</title>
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

        /* ===== DARK MODE VARIABLES ===== */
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

        /* ===== LIGHT MODE VARIABLES ===== */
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

        /* Apply CSS variables */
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

        .ticket-display {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 18px;
            padding: 30px;
            color: white;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3);
        }

        .ticket-number {
            font-size: 72px;
            font-weight: 900;
            text-shadow: 0 4px 20px rgba(0,0,0,0.2);
            letter-spacing: 4px;
        }

        .ticket-display .form-select,
        .ticket-display .form-control {
            border-radius: 12px;
            border: none;
            padding: 10px 18px;
            font-weight: 500;
            background: rgba(255,255,255,0.95);
            color: #333;
        }

        .ticket-display .btn-light {
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            background: white;
            color: #f5576c;
            transition: all 0.3s ease;
        }

        .ticket-display .btn-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* ===== COUNTER BOXES ===== */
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

        /* ===== FEEDBACK SECTION ===== */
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

        /* ===== QUEUE TABLE - FIXED DARK MODE ===== */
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

        /* Table container */
        .queue-table .table {
            margin-bottom: 0;
            color: var(--text-primary) !important;
            background: var(--bg-card) !important;
            border-collapse: collapse;
        }

        /* Table header */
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

        /* Table body rows */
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

        /* Alternating row colors */
        .queue-table .table tbody tr:nth-child(even) {
            background: var(--table-stripe) !important;
        }

        .queue-table .table tbody tr:nth-child(even):hover {
            background: var(--table-hover) !important;
        }

        /* Table text colors */
        .queue-table .table strong {
            color: var(--text-primary) !important;
        }

        .queue-table .table .text-muted {
            color: var(--text-secondary) !important;
        }

        /* Badge styles */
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

        /* ===== NOW SERVING - FIXED DARK MODE ===== */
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

        .card-body .text-muted {
            color: var(--text-secondary) !important;
        }

        .card-body .counter-status {
            color: var(--text-primary) !important;
        }

        .card-body .counter-status strong {
            color: var(--text-primary) !important;
        }

        .card-body .counter-status .now-serving {
            color: #10b981 !important;
        }

        .card-body .counter-status .text-muted {
            color: var(--text-secondary) !important;
        }

        .card-body .counter-status .text-muted strong {
            color: var(--text-primary) !important;
        }

        /* ===== DARK MODE TOGGLE ===== */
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

        /* ===== DROPDOWN ===== */
        optgroup {
            font-weight: 700;
            color: var(--accent-color);
            background: var(--bg-secondary);
            font-size: 0.9rem;
            padding: 6px 0;
        }

        .dark-mode optgroup {
            background: var(--bg-secondary);
            color: #8b5cf6;
        }

        optgroup option {
            font-weight: 400;
            color: var(--text-primary);
            padding: 5px 12px 5px 20px;
            font-size: 0.85rem;
        }

        .dark-mode optgroup option {
            background: var(--input-bg);
            color: var(--text-primary);
        }

        /* ===== FORM ELEMENTS DARK MODE ===== */
        .dark-mode .form-control,
        .dark-mode .form-select {
            background: var(--input-bg);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        .dark-mode .form-control::placeholder {
            color: var(--text-secondary);
        }

        .dark-mode .form-control:focus,
        .dark-mode .form-select:focus {
            background: var(--input-bg);
            color: var(--text-primary);
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.25);
        }

        /* ===== NOW SERVING CLASSES ===== */
        .now-serving {
            font-size: 20px;
            font-weight: 700;
            color: #10b981 !important;
        }

        .serving-ticket {
            font-size: 24px;
            font-weight: 800;
            color: #10b981 !important;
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .main-container { padding: 15px; }
            .header-title { font-size: 1.5rem; }
            .ticket-number { font-size: 48px; }
            .counter-box { margin-bottom: 15px; }
            .dark-toggle { bottom: 10px; left: 10px; padding: 8px 14px; font-size: 0.75rem; }
            .queue-table .table thead th { font-size: 0.65rem; padding: 8px 5px; }
            .queue-table .table tbody td { padding: 8px 5px; font-size: 0.85rem; }
        }

        @media (max-width: 576px) {
            .header-title { font-size: 1.2rem; }
            .ticket-number { font-size: 36px; }
            .ticket-display { padding: 20px; }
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
                <p class="header-subtitle"><i class="fas fa-clock"></i> HR Queuing System</p>
                <span class="header-badge"><i class="fas fa-check-circle"></i> Serving with Excellence</span>
            </div>

            <!-- TICKET GENERATOR & NOW SERVING -->
            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="ticket-display">
                        <h4><i class="fas fa-ticket-alt"></i> Get Your Queue Number</h4>
                        <div class="ticket-number" id="currentTicket">--</div>
                        <div class="mt-3">
                            <select id="serviceType" class="form-select mb-2">
                                <option value="">Select Service</option>
                                <?php
                                $sql = "SELECT st.*, c.counter_number, c.assigned_official 
                                        FROM service_types st 
                                        LEFT JOIN counters c ON st.counter_id = c.id 
                                        WHERE st.is_active = 1 
                                        ORDER BY c.counter_number, st.service_name";
                                $result = $conn->query($sql);
                                $current_counter = '';
                                while($row = $result->fetch_assoc()) {
                                    $official_name = $row['assigned_official'];
                                    $counter_label = $row['counter_number'] ? "Counter {$row['counter_number']} - {$official_name}" : "Unassigned";
                                    if ($current_counter != $counter_label) {
                                        if ($current_counter != '') {
                                            echo "</optgroup>";
                                        }
                                        $label_suffix = ($row['counter_number'] == '8') ? ' ⭐ NEW' : '';
                                        echo "<optgroup label='{$counter_label}{$label_suffix}'>";
                                        $current_counter = $counter_label;
                                    }
                                    echo "<option value='{$row['id']}'>{$row['service_name']}</option>";
                                }
                                if ($current_counter != '') {
                                    echo "</optgroup>";
                                }
                                ?>
                            </select>
                            <input type="text" id="clientName" class="form-control mb-2" placeholder="Your Name (Optional)">
                            <button onclick="generateTicket()" class="btn btn-light w-100">
                                <i class="fas fa-ticket-alt"></i> Get Queue Number
                            </button>
                            <div id="ticketMessage" class="mt-2" style="display:none;"></div>
                        </div>
                    </div>
                </div>
                
                <!-- NOW SERVING -->
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white border-0 rounded-top">
                            <h5 class="mb-0"><i class="fas fa-bullhorn"></i> Now Serving</h5>
                        </div>
                        <div class="card-body" id="nowServingContent">
                            <?php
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
                                    echo "</div>";
                                }
                            } else {
                                echo "<p class='text-muted text-center py-4'><i class='fas fa-hourglass-half'></i> No one is currently being served</p>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COUNTERS -->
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

            <!-- FEEDBACK SECTION -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="feedback-section">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4><i class="fas fa-star" style="color: #f59e0b;"></i> Share Your Experience</h4>
                                <p class="mb-0">Your feedback helps us improve our HR services.</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="feedback.php" class="btn btn-primary feedback-btn">
                                    <i class="fas fa-pen"></i> Give Feedback
                                </a>
                                <a href="feedback_dashboard.php" class="btn btn-success feedback-btn mt-2 mt-md-0">
                                    <i class="fas fa-chart-bar"></i> Dashboard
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

        function generateTicket() {
            const serviceType = $('#serviceType').val();
            const clientName = $('#clientName').val() || 'Walk-in';
            
            if (!serviceType) {
                alert('Please select a service type.');
                return;
            }
            
            $.ajax({
                url: 'generate_ticket.php',
                method: 'POST',
                data: { 
                    service_type: serviceType, 
                    client_name: clientName 
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        $('#currentTicket').text(response.ticket_number);
                        $('#clientName').val('');
                        $('#ticketMessage').html('<div class="alert alert-success">' + response.message + '</div>').show();
                        refreshAll();
                        setTimeout(() => {
                            $('#currentTicket').text('--');
                            $('#ticketMessage').hide();
                        }, 5000);
                    } else {
                        $('#ticketMessage').html('<div class="alert alert-danger">' + response.message + '</div>').show();
                    }
                },
                error: function() {
                    alert('Error generating ticket. Please try again.');
                }
            });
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
                            if(confirm('Service completed! Would you like to give feedback?')) {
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

        function refreshNowServing() {
            $.ajax({
                url: 'get_now_serving.php',
                success: function(data) {
                    $('#nowServingContent').html(data);
                }
            });
        }

        function refreshAll() {
            refreshQueue();
            refreshNowServing();
            location.reload();
        }

        setInterval(refreshQueue, 10000);
        setInterval(refreshNowServing, 10000);
    </script>
</body>
</html>