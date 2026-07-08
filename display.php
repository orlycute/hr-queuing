<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Monitor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #1a1a2e;
            color: white;
            padding: 20px;
            min-height: 100vh;
        }
        .monitor-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background: linear-gradient(135deg, #16213e, #0f3460);
            border-radius: 15px;
        }
        .header h1 {
            font-size: 48px;
            margin: 0;
            color: #e94560;
        }
        .header p {
            font-size: 24px;
            color: #eee;
            margin-top: 10px;
        }
        .now-serving-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .counter-card {
            background: #16213e;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            border: 2px solid #0f3460;
            transition: all 0.3s;
        }
        .counter-card:hover {
            transform: scale(1.02);
            border-color: #e94560;
        }
        .counter-card h2 {
            font-size: 28px;
            color: #e94560;
            margin-top: 0;
        }
        .ticket-number-large {
            font-size: 72px;
            font-weight: bold;
            color: #00d2ff;
            margin: 20px 0;
        }
        .service-name {
            font-size: 20px;
            color: #ccc;
        }
        .ready-text {
            font-size: 32px;
            color: #666;
        }
        .waiting-queue {
            background: #16213e;
            border-radius: 15px;
            padding: 20px;
            border: 2px solid #0f3460;
        }
        .waiting-queue h2 {
            color: #e94560;
            margin-bottom: 20px;
        }
        .queue-item {
            display: inline-block;
            background: #0f3460;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 8px;
            font-size: 18px;
            border: 1px solid #1a4a8a;
        }
        .queue-item:hover {
            background: #1a4a8a;
            transform: scale(1.05);
        }
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .status-active {
            background: #00ff88;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
        .current-time {
            font-size: 20px;
            color: #888;
            margin-top: 10px;
        }
        @media (max-width: 768px) {
            .now-serving-grid {
                grid-template-columns: 1fr;
            }
            .header h1 {
                font-size: 32px;
            }
            .ticket-number-large {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="monitor-container">
        <div class="header">
            <h1><?php echo COMPANY_NAME; ?></h1>
            <p>HR Queuing Monitoring System</p>
            <div class="current-time" id="currentTime"></div>
        </div>

        <div class="now-serving-grid">
            <?php
            $sql = "SELECT c.*, q.ticket_number, q.service_type, q.client_name 
                    FROM counters c 
                    LEFT JOIN queue_tickets q ON c.id = q.counter_id AND q.status = 'serving' 
                    WHERE c.is_active = 1 
                    ORDER BY c.id";
            $result = $conn->query($sql);
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="counter-card">
                    <h2>Counter <?php echo $row['counter_number']; ?></h2>
                    <?php if($row['ticket_number']): ?>
                        <div class="ticket-number-large"><?php echo $row['ticket_number']; ?></div>
                        <div class="service-name"><?php echo $row['service_type']; ?></div>
                        <?php if($row['client_name'] && $row['client_name'] != 'Walk-in'): ?>
                            <div class="service-name" style="font-size:16px;color:#888;">Client: <?php echo $row['client_name']; ?></div>
                        <?php endif; ?>
                        <div style="margin-top:10px;">
                            <span class="status-indicator status-active"></span>
                            <span style="color:#00ff88;">Now Serving</span>
                        </div>
                    <?php else: ?>
                        <div class="ready-text">Ready</div>
                        <div style="margin-top:10px;color:#666;">Waiting for client</div>
                    <?php endif; ?>
                </div>
                <?php
            }
            ?>
        </div>

        <div class="waiting-queue">
            <h2>Waiting Queue</h2>
            <div id="waitingQueue">
                <?php
                $sql = "SELECT ticket_number FROM queue_tickets 
                        WHERE status = 'waiting' 
                        ORDER BY created_at ASC LIMIT 30";
                $result = $conn->query($sql);
                if($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<span class='queue-item'>{$row['ticket_number']}</span>";
                    }
                } else {
                    echo "<p style='color:#666;'>No clients waiting</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        function updateTime() {
            const now = new Date();
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('currentTime').textContent = 
                'Current Time: ' + now.toLocaleDateString('en-US', options);
        }
        updateTime();
        setInterval(updateTime, 1000);
        setInterval(() => {
            location.reload();
        }, 5000);
    </script>
</body>
</html>