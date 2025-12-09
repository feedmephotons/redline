<?php
// Email debugging script
header('Content-Type: text/html; charset=UTF-8');

// Load settings
$settings_file = 'settings.json';
if (file_exists($settings_file)) {
    $settings = json_decode(file_get_contents($settings_file), true);
    $to = $settings['contact_email'] ?? 'admin@redlinedemolition.com';
} else {
    $to = "admin@redlinedemolition.com";
}

echo "<h1>Email Configuration Test</h1>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Configured Email:</strong> " . htmlspecialchars($to) . "</p>";

// Check mail configuration
echo "<h2>Server Mail Configuration</h2>";
echo "<pre>";
echo "sendmail_path: " . ini_get('sendmail_path') . "\n";
echo "SMTP: " . ini_get('SMTP') . "\n";
echo "smtp_port: " . ini_get('smtp_port') . "\n";
echo "mail.add_x_header: " . ini_get('mail.add_x_header') . "\n";
echo "</pre>";

// Test simple email
if (isset($_GET['send'])) {
    $test_subject = "Test Email from Redline Demolition";
    $test_message = "This is a test email sent at " . date('Y-m-d H:i:s');
    $test_headers = "From: noreply@redlinedemolition.com\r\n";
    $test_headers .= "Reply-To: noreply@redlinedemolition.com\r\n";
    $test_headers .= "X-Mailer: PHP/" . phpversion();
    
    $result = mail($to, $test_subject, $test_message, $test_headers);
    
    echo "<h2>Test Email Result</h2>";
    if ($result) {
        echo "<p style='color: green;'><strong>Success!</strong> Email function returned true. Check your inbox at: " . htmlspecialchars($to) . "</p>";
    } else {
        echo "<p style='color: red;'><strong>Failed!</strong> The mail() function returned false.</p>";
        $error = error_get_last();
        if ($error) {
            echo "<p><strong>Last Error:</strong> " . htmlspecialchars($error['message']) . "</p>";
        }
    }
} else {
    echo "<p><a href='?send=1' style='background: #a60000; color: white; padding: 10px 20px; text-decoration: none; display: inline-block;'>Send Test Email</a></p>";
}

// Check for common issues
echo "<h2>Common Issues Check</h2>";
echo "<ul>";

// Check if mail function exists
if (function_exists('mail')) {
    echo "<li style='color: green;'>✓ mail() function is available</li>";
} else {
    echo "<li style='color: red;'>✗ mail() function is NOT available</li>";
}

// Check if we're on localhost
if (in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1', '::1'])) {
    echo "<li style='color: orange;'>⚠ Running on localhost - email may not work without SMTP configuration</li>";
}

// Check disable_functions
$disabled = ini_get('disable_functions');
if ($disabled && strpos($disabled, 'mail') !== false) {
    echo "<li style='color: red;'>✗ mail() function is disabled in PHP configuration</li>";
}

echo "</ul>";

// Alternative solutions
echo "<h2>Alternative Solutions</h2>";
echo "<p>If the basic mail() function isn't working, you have several options:</p>";
echo "<ol>";
echo "<li><strong>Use SMTP:</strong> Configure PHP to use an SMTP server (like Gmail, SendGrid, or your host's SMTP)</li>";
echo "<li><strong>Use PHPMailer:</strong> A popular library that supports SMTP authentication</li>";
echo "<li><strong>Contact your host:</strong> Many shared hosts require specific configuration for mail() to work</li>";
echo "<li><strong>Use a third-party service:</strong> Services like SendGrid, Mailgun, or Amazon SES</li>";
echo "</ol>";

// Form test
echo "<h2>Form Submission Test</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Received POST Data:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Try to process like the actual form
    $name = $_POST['name'] ?? 'Test User';
    $email = $_POST['email'] ?? 'test@example.com';
    $message = $_POST['message'] ?? 'Test message';
    
    $subject = "Test Form Submission";
    $body = "Name: $name\nEmail: $email\nMessage: $message";
    $headers = "From: $email\r\nReply-To: $email";
    
    $result = mail($to, $subject, $body, $headers);
    echo "<p>Form email result: " . ($result ? "SUCCESS" : "FAILED") . "</p>";
}
?>

<form method="POST" style="max-width: 400px; margin-top: 20px;">
    <h3>Test Form Submission</h3>
    <p>
        <label>Name:<br>
        <input type="text" name="name" value="Test User" style="width: 100%; padding: 5px;">
        </label>
    </p>
    <p>
        <label>Email:<br>
        <input type="email" name="email" value="test@example.com" style="width: 100%; padding: 5px;">
        </label>
    </p>
    <p>
        <label>Message:<br>
        <textarea name="message" style="width: 100%; padding: 5px;">This is a test message</textarea>
        </label>
    </p>
    <p>
        <button type="submit" style="background: #a60000; color: white; padding: 10px 20px; border: none; cursor: pointer;">Submit Test Form</button>
    </p>
</form>

<hr style="margin: 30px 0;">
<p><a href="admin.php">Go to Admin Panel</a> | <a href="index.html">Back to Site</a></p>