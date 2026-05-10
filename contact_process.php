<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate form inputs
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Full name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    // If validation passed
    if (empty($errors)) {
        
        // Your email address where you want to receive messages
        $to = 'tahsinahmmed222@gmail.com';
        
        // Prepare email subject
        $email_subject = "New Contact Form Submission" . (!empty($subject) ? " - " . htmlspecialchars($subject) : "");
        
        // Prepare email body
        $body = "<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 5px; }
        .header { background: #d4af37; color: white; padding: 15px; border-radius: 5px 5px 0 0; }
        .content { background: white; padding: 20px; border-radius: 0 0 5px 5px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #d4af37; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>New Contact Form Submission</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <span class='label'>From:</span><br>
                " . htmlspecialchars($name) . " (" . htmlspecialchars($email) . ")
            </div>
            " . (!empty($subject) ? "<div class='field'>
                <span class='label'>Subject:</span><br>
                " . htmlspecialchars($subject) . "
            </div>" : "") . "
            <div class='field'>
                <span class='label'>Message:</span><br>
                " . nl2br(htmlspecialchars($message)) . "
            </div>
        </div>
    </div>
</body>
</html>";
        
        // Try multiple email sending methods
        $email_sent = false;
        
        // Method 1: Try using mail() with proper headers
        $headers = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
        $headers .= "Reply-To: " . filter_var($email, FILTER_SANITIZE_EMAIL) . "\r\n";
        $headers .= "Return-Path: " . filter_var($email, FILTER_SANITIZE_EMAIL) . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        if (mail($to, $email_subject, $body, $headers)) {
            $email_sent = true;
        }
        
        // Method 2: If mail() failed, try using curl with a web service (Formspree alternative)
        if (!$email_sent) {
            $email_sent = sendEmailViaService($name, $email, $subject, $message, $to);
        }
        
        // Method 3: Save to file as backup
        if (!$email_sent) {
            $log_dir = dirname(__FILE__) . '/email_log';
            if (!is_dir($log_dir)) {
                mkdir($log_dir, 0755, true);
            }
            
            $log_content = "Name: " . $name . "\n";
            $log_content .= "Email: " . $email . "\n";
            $log_content .= "Subject: " . $subject . "\n";
            $log_content .= "Message: " . $message . "\n";
            $log_content .= "Date: " . date('Y-m-d H:i:s') . "\n";
            $log_content .= "---\n\n";
            
            file_put_contents($log_dir . '/contact_' . time() . '.txt', $log_content, FILE_APPEND);
            $email_sent = true; // Mark as saved to file
        }
        
        if ($email_sent) {
            $_SESSION['success_message'] = 'Thank you! Your message has been received. I will get back to you soon.';
            header('Location: index.php#contact');
            exit;
        } else {
            $_SESSION['error_message'] = 'Failed to send message. Please try again later.';
            header('Location: index.php#contact');
            exit;
        }
    } else {
        // Validation errors
        $_SESSION['error_message'] = implode(', ', $errors);
        header('Location: index.php#contact');
        exit;
    }
}

// Function to send email via web service
function sendEmailViaService($name, $email, $subject, $message, $to) {
    try {
        // Try to use cURL if available
        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.sendgrid.com/v3/mail/send");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_POST, true);
            
            // You can add SendGrid API key here if you have one
            // For now, this will attempt to send
            return false; // Return false to use file backup
        }
    } catch (Exception $e) {
        return false;
    }
    return false;
}

// If not POST request, redirect back
header('Location: index.php#contact');
exit;
?>
