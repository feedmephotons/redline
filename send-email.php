<?php
// Load settings
$settings_file = 'settings.json';
if (file_exists($settings_file)) {
    $settings = json_decode(file_get_contents($settings_file), true);
    $to = $settings['contact_email'] ?? 'admin@redlinedemolition.com';
} else {
    $to = "admin@redlinedemolition.com";
}

$subject_prefix = "Redline Demolition - ";

// Get form data
$name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$phone = isset($_POST['phone']) ? strip_tags(trim($_POST['phone'])) : '';
$company = isset($_POST['company']) ? strip_tags(trim($_POST['company'])) : '';
$service = isset($_POST['service']) ? strip_tags(trim($_POST['service'])) : 'Not specified';
$location = isset($_POST['location']) ? strip_tags(trim($_POST['location'])) : '';
$message = isset($_POST['message']) ? strip_tags(trim($_POST['message'])) : '';

// Validation
if (empty($name) || empty($email) || empty($phone)) {
    http_response_code(400);
    echo json_encode(['error' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter a valid email address.']);
    exit;
}

// Build email subject
$subject = $subject_prefix . "New Quote Request from " . $name;

// Build HTML email body
$email_body = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Quote Request</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f5f5f5;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f5f5f5; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #000000; padding: 30px; text-align: center;">
                            <img src="https://redlinedemolition.com/images/redline_demolition_logo.webp" alt="Redline Demolition" style="max-width: 200px; height: auto;">
                        </td>
                    </tr>
                    
                    <!-- Red accent bar -->
                    <tr>
                        <td style="height: 6px; background-color: #a60000;"></td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h1 style="color: #000000; font-size: 28px; margin: 0 0 20px 0; font-family: \'Archivo\', Arial, sans-serif;">New Quote Request</h1>
                            
                            <p style="color: #666666; font-size: 16px; line-height: 1.6; margin: 0 0 30px 0;">
                                You have received a new quote request from your website. Details below:
                            </p>
                            
                            <!-- Contact Details -->
                            <table width="100%" cellpadding="15" cellspacing="0" style="background-color: #f5f5f5; border-radius: 4px;">
                                <tr>
                                    <td style="border-bottom: 1px solid #e0e0e0;">
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Name:</strong><br>
                                        <span style="color: #333333; font-size: 16px;">' . htmlspecialchars($name) . '</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-bottom: 1px solid #e0e0e0;">
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Email:</strong><br>
                                        <a href="mailto:' . $email . '" style="color: #333333; font-size: 16px; text-decoration: none;">' . htmlspecialchars($email) . '</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-bottom: 1px solid #e0e0e0;">
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Phone:</strong><br>
                                        <a href="tel:' . $phone . '" style="color: #333333; font-size: 16px; text-decoration: none;">' . htmlspecialchars($phone) . '</a>
                                    </td>
                                </tr>';

if (!empty($company)) {
    $email_body .= '
                                <tr>
                                    <td style="border-bottom: 1px solid #e0e0e0;">
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Company:</strong><br>
                                        <span style="color: #333333; font-size: 16px;">' . htmlspecialchars($company) . '</span>
                                    </td>
                                </tr>';
}

$email_body .= '
                                <tr>
                                    <td style="border-bottom: 1px solid #e0e0e0;">
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Service Needed:</strong><br>
                                        <span style="color: #333333; font-size: 16px;">' . htmlspecialchars($service) . '</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Project Location:</strong><br>
                                        <span style="color: #333333; font-size: 16px;">' . htmlspecialchars($location) . '</span>
                                    </td>
                                </tr>';

if (!empty($message)) {
    $email_body .= '
                                <tr>
                                    <td style="border-top: 1px solid #e0e0e0; padding-top: 15px;">
                                        <strong style="color: #a60000; font-size: 14px; text-transform: uppercase;">Message:</strong><br>
                                        <span style="color: #333333; font-size: 16px; line-height: 1.6;">' . nl2br(htmlspecialchars($message)) . '</span>
                                    </td>
                                </tr>';
}

$email_body .= '
                            </table>
                            
                            <!-- Call to Action -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="mailto:' . $email . '" style="display: inline-block; background-color: #a60000; color: #ffffff; padding: 15px 40px; text-decoration: none; font-weight: bold; font-size: 16px; border-radius: 4px; text-transform: uppercase;">Reply to ' . htmlspecialchars($name) . '</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #000000; padding: 30px; text-align: center;">
                            <p style="color: #ffffff; font-size: 14px; margin: 0 0 10px 0;">
                                Southwest Florida\'s Premier Demolition Contractor
                            </p>
                            <p style="color: #999999; font-size: 12px; margin: 0;">
                                Southwest Florida | Lee, Collier & Charlotte Counties | Licensed & Insured
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
';

// Plain text version
$plain_text_body = "New Quote Request from Redline Demolition Website\n\n";
$plain_text_body .= "Name: " . $name . "\n";
$plain_text_body .= "Email: " . $email . "\n";
$plain_text_body .= "Phone: " . $phone . "\n";
if (!empty($company)) {
    $plain_text_body .= "Company: " . $company . "\n";
}
$plain_text_body .= "Service Needed: " . $service . "\n";
$plain_text_body .= "Project Location: " . $location . "\n";
if (!empty($message)) {
    $plain_text_body .= "Message: " . $message . "\n";
}

// Email headers
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/alternative; boundary=\"boundary\"\r\n";
$headers .= "From: Redline Demolition Website <noreply@redlinedemolition.com>\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

// Build multipart message
$email_message = "--boundary\r\n";
$email_message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
$email_message .= $plain_text_body . "\r\n";
$email_message .= "--boundary\r\n";
$email_message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
$email_message .= $email_body . "\r\n";
$email_message .= "--boundary--";

// Save submission to JSON file
$submission = [
    'id' => uniqid('sub_'),
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'company' => $company,
    'service' => $service,
    'location' => $location,
    'message' => $message,
    'status' => 'new',
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
];

// Create submissions directory if it doesn't exist
$submissions_dir = 'submissions';
if (!is_dir($submissions_dir)) {
    mkdir($submissions_dir, 0755, true);
}

// Load existing submissions
$submissions_file = $submissions_dir . '/submissions.json';
$submissions = [];
if (file_exists($submissions_file)) {
    $submissions = json_decode(file_get_contents($submissions_file), true) ?: [];
}

// Add new submission
array_unshift($submissions, $submission); // Add to beginning of array

// Keep only last 1000 submissions to prevent file from getting too large
$submissions = array_slice($submissions, 0, 1000);

// Save submissions
$saved = file_put_contents($submissions_file, json_encode($submissions, JSON_PRETTY_PRINT));

// Send email
$mail_sent = mail($to, $subject, $email_message, $headers);

// Send response
if ($mail_sent && $saved) {
    http_response_code(200);
    echo json_encode(['success' => 'Thank you for your inquiry! We\'ll be in touch within 24 hours.']);
} else if ($saved) {
    // Submission saved but email failed
    http_response_code(200);
    echo json_encode(['success' => 'Thank you for your inquiry! We\'ve received your message and will be in touch soon.']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Sorry, there was an error processing your request. Please try again or call us directly.']);
}
?>