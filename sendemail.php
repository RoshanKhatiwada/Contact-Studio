
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';

$alert = '';

// Load SMTP configuration
$config = ['demo_mode' => true];

if (file_exists(__DIR__ . '/config.php')) {
    $config = require __DIR__ . '/config.php';
}

// Check form submission
if (isset($_POST['submit'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate input
    if (empty($name) || empty($email) || empty($message)) {

        $alert = '<div class="alert-error">
                    <span>Please fill in all fields.</span>
                  </div>';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $alert = '<div class="alert-error">
                    <span>Please enter a valid email address.</span>
                  </div>';

    } elseif (
        strlen($name) > 100 ||
        strlen($email) > 254 ||
        strlen($message) > 5000
    ) {

        $alert = '<div class="alert-error">
                    <span>Input exceeds the allowed length.</span>
                  </div>';

    } elseif ($config['demo_mode'] ?? true) {

        $alert = '<div class="alert-success">
                    <span>Form submitted successfully!
                    Demo mode: no email was sent.</span>
                  </div>';

    } else {

        $mail = new PHPMailer(true);

        try {

            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = $config['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['smtp_username'];
            $mail->Password = $config['smtp_password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $config['smtp_port'];
            $mail->CharSet = 'UTF-8';
            $mail->Timeout = 15;

            // Sender and recipient
            $mail->setFrom(
                $config['sender_email'],
                'Contact Form'
            );

            $mail->addAddress(
                $config['recipient_email']
            );

            // Reply to the form submitter
            $mail->addReplyTo($email, $name);

            // Email content
            $mail->isHTML(false);

            $mail->Subject = 'Message Received (Contact Page)';

            $mail->Body = "Name: $name\n"
                        . "Email: $email\n\n"
                        . "Message:\n$message";

            // Send email
            $mail->send();

            $alert = '<div class="alert-success">
                        <span>Message Sent!
                        Thank you for contacting us.</span>
                      </div>';

        } catch (Exception $e) {

            error_log($mail->ErrorInfo);

            $alert = '<div class="alert-error">
                        <span>Unable to send message.
                        Please try again.</span>
                      </div>';
        }
    }
}
