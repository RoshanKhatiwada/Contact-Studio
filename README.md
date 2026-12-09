# Contact Studio — PHP Email Contact Form

A responsive contact form built using PHP, HTML, CSS, JavaScript and PHPMailer. The application demonstrates server-side input validation, SMTP integration, error handling and a modern user interface.

## Live demo

[Open the contact form](https://roshan-khatiwada.site.je/Email/)

The public portfolio demo validates sample submissions without sending email. Actual SMTP delivery requires private configuration and a working mail connection.

## Features

- Responsive navy-and-white interface with accessible labels and keyboard focus states
- Message character counter and input length limits
- Server-side validation, escaped form values and inline feedback
- Demo mode by default, without requiring PHPMailer or private credentials
- Optional Brevo SMTP integration through PHPMailer, with Reply-To support
- CSRF validation and a basic per-session sending cooldown in live mode
- No external frontend libraries or permanent application-level message storage in demo mode

## Project structure

| File | Purpose |
| --- | --- |
| `index.php` | Contact form and feedback interface |
| `style.css` | Responsive styling |
| `script.js` | Message character counter |
| `sendemail.php` | Form validation and optional SMTP delivery |
| `config.example.php` | Placeholder configuration for local testing |
| `.gitignore` | Excludes private configuration and local files |

## Local setup

Requires PHP 8.0 or newer. Clone the repository or download its files, open the project directory in a terminal, then run:

```sh
php -S localhost:8000
```

Visit <http://localhost:8000>. Demo mode works without additional dependencies. Submit sample details to test validation and feedback.

### Optional SMTP testing

1. Keep or install PHPMailer from its official repository: <https://github.com/PHPMailer/PHPMailer>. Place its `src` directory inside `phpmailer/` or `PHPMailer/` in the project.
2. Copy `config.example.php` to `config.php`. Enter your private SMTP login, key, verified sender and recipient.
3. Set `demo_mode` to `false` in the private configuration.
4. Ensure the SMTP server and port are accessible. Port 587 uses STARTTLS; port 465 uses implicit TLS.
5. Submit the form and check the recipient inbox and provider delivery logs.

Successful SMTP delivery depends on the provider, sender verification, network access and configuration. The local development server is not intended for public production use.

## Deployment

For the InfinityFree demo, upload `index.php`, `style.css`, `script.js` and `sendemail.php` to `htdocs/Email/`. Do not upload `config.php`, `.git`, or any real credentials. The demo works without the PHPMailer library. GitHub Pages cannot run PHP.

## Security notes

Never commit SMTP credentials. Rotate any exposed keys and passwords. The application uses server-side validation and escapes values rendered in HTML. In live mode it checks CSRF tokens and applies a basic session cooldown; a production public form would also require robust rate limiting, anti-spam protection, HTTPS and secret storage outside the web root. Hosting logs may exist independently of the application.

## Author

Roshan Khatiwada — [GitHub](https://github.com/RoshanKhatiwada)
