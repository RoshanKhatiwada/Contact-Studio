<?php
require_once __DIR__ . '/sendemail.php';
function escapeContact(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="A responsive PHP contact form with server-side validation and SMTP integration.">
  <title>Contact Studio | PHP Contact Form</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>

<body>
  <div class="page-shell">
    <header class="site-header">
      <a class="brand" href="./" aria-label="Contact Studio home">
        <span class="brand-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="3" />
            <path d="m4 7 8 6 8-6" />
          </svg></span>
        <span>contact<span class="brand-accent">studio.</span></span>
      </a>
      <a class="source-link" href="https://github.com/RoshanKhatiwada/PHP-based-email-sending" target="_blank" rel="noopener noreferrer">View source <span aria-hidden="true">↗</span></a>
    </header>
    <main class="main-content">
      <section class="intro">
        <div class="eyebrow"><span></span> PHP / SMTP INTEGRATION</div>
        <h1>Good conversations<br>start with a message<span>.</span></h1>
        <p>A simple, thoughtfully built contact form for modern web applications.</p>
      </section>
      <section class="contact-card" aria-label="Contact form">
        <aside class="contact-info">
          <div class="panel-content">
            <span class="panel-kicker">LET’S CONNECT</span>
            <h2>Get in touch.</h2>
            <p>Have a question, an idea, or something to share? Use the form to start the conversation.</p>
            <div class="features">
              <div class="feature"><span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="3" />
                    <path d="m4 7 8 6 8-6" />
                  </svg></span>
                <div><strong>Email integration</strong><span>PHPMailer &amp; Brevo SMTP</span></div>
              </div>
              <div class="feature"><span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3 4 6v6c0 4.5 3 7 8 9 5-2 8-4.5 8-9V6l-8-3Z" />
                    <path d="m9 12 2 2 4-4" />
                  </svg></span>
                <div><strong>Validated submissions</strong><span>Server-side checks in PHP</span></div>
              </div>
              <div class="feature"><span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m8 6-6 6 6 6m8-12 6 6-6 6m-3-15-2 18" />
                  </svg></span>
                <div><strong>Built for the web</strong><span>Responsive, accessible layout</span></div>
              </div>
            </div>
          </div>
          <div class="panel-footer"><span class="status-dot"></span><?= $demoMode ? 'Portfolio demonstration' : 'Email delivery enabled' ?></div>
          <div class="decoration" aria-hidden="true"></div>
        </aside>
        <div class="contact-form">
          <div class="form-heading">
            <div>
              <h2>Send a message</h2>
              <p>All fields are required.</p>
            </div><span class="mode-tag"><span></span><?= $demoMode ? 'Demo mode' : 'Live mode' ?></span>
          </div>
          <?php if ($demoMode): ?>
            <div class="demo-notice"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5m0-9v1" stroke-linecap="round" />
              </svg><span>Try the form with sample details. Messages are validated but not emailed.</span></div>
          <?php endif; ?>
          <?php if ($feedback !== null): ?>
            <div class="notice notice-<?= escapeContact($feedback['type']) ?>" role="<?= $feedback['type'] === 'error' ? 'alert' : 'status' ?>">
              <strong><?= $feedback['type'] === 'success' ? 'Submission complete' : 'Please check your submission' ?></strong>
              <span><?= escapeContact($feedback['message']) ?></span>
            </div>
          <?php endif; ?>
          <form action="" method="post" class="contact" id="contact-form">
            <?php if (!$demoMode): ?><input type="hidden" name="csrf" value="<?= escapeContact($csrf) ?>"><?php endif; ?>
            <div class="field-row">
              <div class="field"><label for="name">Full name</label><input id="name" name="name" autocomplete="name" maxlength="100" placeholder="e.g. Alex Morgan" value="<?= escapeContact($form['name']) ?>" required></div>
              <div class="field"><label for="email">Email address</label><input type="email" id="email" name="email" autocomplete="email" maxlength="254" placeholder="alex@example.com" value="<?= escapeContact($form['email']) ?>" required></div>
            </div>
            <div class="field"><label for="message">Your message</label><textarea id="message" name="message" rows="6" maxlength="5000" placeholder="Tell us what’s on your mind…" aria-describedby="message-count" required><?= escapeContact($form['message']) ?></textarea>
              <div class="field-meta"><span>Share a little about your enquiry.</span><span id="message-count">0 / 5000</span></div>
            </div>
            <button type="submit" name="submit" value="1" class="send-btn"><span><?= $demoMode ? 'Submit demo message' : 'Send message' ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13" />
              </svg></button>
            <p class="form-note"><?= $demoMode ? 'Demo submissions are not sent or stored by the application.' : 'Your message will be forwarded to the configured recipient.' ?></p>
          </form>
        </div>
      </section>
    </main>
    <footer class="site-footer"><span>Designed &amp; developed by Roshan Khatiwada</span><span>PHP · HTML · CSS · JavaScript</span></footer>
  </div>
</body>

</html>