<?php

use PHPMailer\PHPMailer\PHPMailer;

$config = ['demo_mode' => true];
if (is_file(__DIR__ . '/config.php')) {
    $loaded = require __DIR__ . '/config.php';
    if (is_array($loaded)) $config = array_replace($config, $loaded);
}
$demoMode = ($config['demo_mode'] ?? true) !== false;
$form = ['name' => '', 'email' => '', 'message' => ''];
$feedback = null;
$csrf = '';
if (!$demoMode) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['contact_csrf'])) $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
    $csrf = $_SESSION['contact_csrf'];
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return;
foreach ($form as $field => $value) {
    $form[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
}
$length = static function (string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
};
$error = static function (string $message): array {
    return ['type' => 'error', 'message' => $message];
};
if (in_array('', $form, true)) {
    $feedback = $error('Please complete all three fields.');
} elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
    $feedback = $error('Please enter a valid email address.');
} elseif ($length($form['name']) > 100 || strlen($form['email']) > 254 || $length($form['message']) > 5000) {
    $feedback = $error('One or more fields exceed the allowed length.');
} elseif ($demoMode) {
    $feedback = ['type' => 'success', 'message' => 'Your form passed validation. This is a demo, so no email was sent.'];
    $form = array_fill_keys(array_keys($form), '');
} elseif (!is_string($_POST['csrf'] ?? null) || !hash_equals($csrf, $_POST['csrf'])) {
    $feedback = $error('Your session has expired. Refresh the page and try again.');
} elseif (time() - (int) ($_SESSION['contact_last_sent'] ?? 0) < 30) {
    $feedback = $error('Please wait 30 seconds before sending another message.');
} else {
    try {
        // Only load PHPMailer when real email delivery is enabled.
        $library = null;
        foreach (['phpmailer/src', 'PHPMailer/src', 'phpmailer', 'PHPMailer'] as $path) {
            $dir = __DIR__ . '/' . $path;
            if (is_file($dir . '/Exception.php') && is_file($dir . '/PHPMailer.php') && is_file($dir . '/SMTP.php')) {
                $library = $dir;
                break;
            }
        }
        if ($library === null) throw new RuntimeException('PHPMailer library is missing.');
        require_once $library . '/Exception.php';
        require_once $library . '/PHPMailer.php';
        require_once $library . '/SMTP.php';
        foreach (['smtp_host', 'smtp_username', 'smtp_password', 'smtp_port', 'sender_email', 'recipient_email'] as $key) {
            if (empty($config[$key])) throw new RuntimeException('SMTP configuration is incomplete.');
        }
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_username'];
        $mail->Password = $config['smtp_password'];
        $mail->Port = (int) $config['smtp_port'];
        $mail->SMTPSecure = $mail->Port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;
        $mail->setFrom($config['sender_email'], 'Contact Form');
        $mail->addAddress($config['recipient_email']);
        $mail->addReplyTo($form['email'], $form['name']);
        $mail->isHTML(false);
        $mail->Subject = 'Message Received (Contact Page)';
        $mail->Body = "Name: {$form['name']}\nEmail: {$form['email']}\n\nMessage:\n{$form['message']}";
        $mail->send();
        $_SESSION['contact_last_sent'] = time();
        $feedback = ['type' => 'success', 'message' => 'Your message was accepted for delivery. Thank you for getting in touch.'];
        $form = array_fill_keys(array_keys($form), '');
    } catch (Throwable $e) {
        // Keep credentials, recipient details and server diagnostics out of the browser.
        error_log('Contact form email delivery failed: ' . get_class($e));
        $feedback = $error('Unable to send your message right now. Please try again later.');
    }
}
