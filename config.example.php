<?php
// Copy to config.php for local SMTP testing only. Never commit real credentials.
return [
    'smtp_host' => 'smtp-relay.brevo.com',
    'smtp_username' => 'YOUR_BREVO_SMTP_LOGIN',
    'smtp_password' => 'YOUR_BREVO_SMTP_KEY',
    'smtp_port' => 587,
    'sender_email' => 'verified-sender@example.com',
    'recipient_email' => 'recipient@example.com',
    'demo_mode' => true
];
