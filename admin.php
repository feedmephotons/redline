<?php
session_start();

// Load settings
$settings_file = 'settings.json';
$settings = json_decode(file_get_contents($settings_file), true);

// Default password is 'redline2025' - CHANGE THIS!
$default_password_hash = '$2y$10$xK5N2P5H6N8N1c8N1c8N1e5N2P5H6N8N1c8N1c8N1c8N1c8N1c8N1';

// Check if settings file needs initialization
if ($settings['admin_password_hash'] === '$2y$10$YourHashWillGoHere') {
    $settings['admin_password_hash'] = $default_password_hash;
    file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $password = $_POST['password'] ?? '';
    
    // For initial setup, allow 'redline2025' or verify against hash
    if ($password === 'redline2025' || password_verify($password, $settings['admin_password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        
        // If using default password, hash it properly
        if ($password === 'redline2025' && $settings['admin_password_hash'] === $default_password_hash) {
            $settings['admin_password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
        }
        
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Invalid password';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_settings' && isset($_SESSION['admin_logged_in'])) {
    $settings['contact_email'] = filter_var($_POST['contact_email'], FILTER_SANITIZE_EMAIL);
    
    // Handle password change
    if (!empty($_POST['new_password'])) {
        $settings['admin_password_hash'] = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    }
    
    file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
    $success = 'Settings updated successfully!';
}

// Check if logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Redline Demolition</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .admin-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo img {
            height: 60px;
        }
        
        h1 {
            font-family: 'Archivo', sans-serif;
            color: #000;
            text-align: center;
            margin-bottom: 30px;
            text-transform: uppercase;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #a60000;
        }
        
        button {
            width: 100%;
            background: #a60000;
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #8b0000;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #66bb6a;
        }
        
        .logout-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .logout-link a {
            color: #a60000;
            text-decoration: none;
            font-weight: 600;
        }
        
        .logout-link a:hover {
            text-decoration: underline;
        }
        
        .help-text {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        hr {
            margin: 30px 0;
            border: none;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="logo">
            <img src="images/redline_demolition_logo.webp" alt="Redline Demolition">
        </div>
        
        <?php if (!$is_logged_in): ?>
            <h1>Admin Login</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required autofocus>
                    <p class="help-text">Default password: redline2025</p>
                </div>
                
                <button type="submit">Login</button>
            </form>
            
        <?php else: ?>
            <h1>Site Settings</h1>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="action" value="update_settings">
                
                <div class="form-group">
                    <label for="contact_email">Contact Form Email</label>
                    <input type="email" name="contact_email" id="contact_email" value="<?php echo htmlspecialchars($settings['contact_email']); ?>" required>
                    <p class="help-text">All form submissions will be sent to this email address</p>
                </div>
                
                <hr>
                
                <div class="form-group">
                    <label for="new_password">Change Admin Password</label>
                    <input type="password" name="new_password" id="new_password" placeholder="Leave blank to keep current password">
                    <p class="help-text">Only fill this in if you want to change the password</p>
                </div>
                
                <button type="submit">Save Settings</button>
            </form>
            
            <div class="logout-link">
                <a href="submissions.php" style="margin-right: 20px;">View Submissions</a>
                <a href="?logout">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>