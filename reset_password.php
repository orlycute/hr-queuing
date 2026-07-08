<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'hr_queuing_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if admin_users table exists
$table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
if ($table_check->num_rows == 0) {
    $create_sql = "CREATE TABLE IF NOT EXISTS admin_users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        email VARCHAR(100),
        role ENUM('admin', 'manager', 'staff') DEFAULT 'staff',
        is_active BOOLEAN DEFAULT TRUE,
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($create_sql);
}

// Delete existing admin
$conn->query("DELETE FROM admin_users WHERE username = 'admin'");

// Insert new admin with password 'admin123'
$hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT INTO admin_users (username, password, full_name, email, role, is_active) VALUES 
('admin', '$hashed_password', 'System Administrator', 'admin@hrsystem.com', 'admin', 1)";

if ($conn->query($sql)) {
    // Verify the password works
    $verify_sql = "SELECT password FROM admin_users WHERE username = 'admin'";
    $verify_result = $conn->query($verify_sql);
    $user = $verify_result->fetch_assoc();
    $password_works = password_verify('admin123', $user['password']);
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Password Reset</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>
            body { 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .container { background: white; padding: 40px; border-radius: 20px; max-width: 500px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); text-align: center; }
            .success { color: #28a745; font-size: 60px; }
            .box { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 15px 0; border: 1px solid #dee2e6; }
            .btn { display: inline-block; padding: 12px 30px; background: #764ba2; color: white; text-decoration: none; border-radius: 50px; margin-top: 15px; }
            .btn:hover { background: #5a3d8a; color: white; }
            .status { padding: 10px; border-radius: 8px; margin: 10px 0; }
            .status-success { background: #d4edda; color: #155724; }
            .status-error { background: #f8d7da; color: #721c24; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='success'>✅</div>
            <h2>Password Reset Successful!</h2>
            <div class='status status-success'>Password verification: " . ($password_works ? '✅ Working' : '❌ Failed') . "</div>
            <div class='box'>
                <p><strong>Username:</strong> <span style='color: #764ba2;'>admin</span></p>
                <p><strong>Password:</strong> <span style='color: #764ba2;'>admin123</span></p>
            </div>
            <a href='admin_login.php' class='btn'>Go to Login</a>
            <p style='margin-top: 15px; font-size: 12px; color: #999;'>If login still fails, please clear your browser cache.</p>
        </div>
    </body>
    </html>";
} else {
    echo "<div style='font-family: Arial; max-width: 500px; margin: 50px auto; padding: 30px; background: #f8d7da; border-radius: 10px; text-align: center; color: #721c24;'>
        <h2>❌ Error</h2>
        <p>" . $conn->error . "</p>
    </div>";
}
?>