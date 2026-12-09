# Contact Studio – PHP Email Contact Form

A modern, responsive contact form application built using PHP, HTML5, CSS3, JavaScript and PHPMailer.

The application combines an intuitive user interface with server-side form validation, SMTP email integration, security-conscious credential management and interactive user feedback.

## Live Demo

**[Launch Contact Studio](https://roshan-khatiwada.site.je/Email/)**

The application is hosted on InfinityFree to support server-side PHP functionality.

The public demonstration allows visitors to test the contact form and its validation features without sending actual emails.

## Project Overview

Contact Studio was developed to demonstrate practical frontend and backend web development through a modern email contact form.

The project was upgraded from a basic PHP email-sending script into a responsive web application with improved user experience, structured backend processing, secure configuration management and optional SMTP email delivery.

## Key Features

- Modern navy-and-white user interface
- Responsive desktop, tablet and mobile layouts
- Interactive contact form
- Real-time message character counter
- Client-side and server-side validation
- Email address validation
- Input length restrictions
- Inline success and error notifications
- Preservation of form inputs when validation fails
- PHPMailer integration
- Brevo SMTP support
- Email Reply-To functionality
- Demo and live operating modes
- CSRF protection in live mode
- Session-based email sending cooldown
- Private credential management
- Accessible form labels and keyboard navigation
- Lightweight interface without external frontend frameworks

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Application structure and contact form |
| CSS3 | Responsive layout and visual design |
| JavaScript | Character counter and user interactions |
| PHP | Backend processing and validation |
| PHPMailer | SMTP email delivery |
| Brevo | SMTP email service |
| PHP Sessions | CSRF protection and sending cooldown |
| Git | Version control |
| GitHub | Source code management |
| InfinityFree | PHP-enabled web hosting |

## Application Modes

The application supports two operating modes.

### Demo Mode

Demo mode is enabled by default when private SMTP configuration is unavailable.

- Accepts sample form submissions.
- Performs server-side input validation.
- Displays success and error notifications.
- Does not send actual emails.
- Does not require SMTP credentials or PHPMailer.
- Does not permanently store submitted messages at the application level.

This mode is used for the publicly hosted portfolio demonstration.

### Live Mode

Live mode enables actual email delivery through PHPMailer and Brevo SMTP.

- Authenticates with the configured SMTP server.
- Sends validated contact messages to a configured recipient.
- Supports replying directly to the form submitter.
- Implements CSRF token validation.
- Applies a 30-second session-based sending cooldown.
- Handles email delivery errors without exposing sensitive server information.

Live mode requires valid private credentials, sender verification and an accessible SMTP server.

## How It Works

1. The user enters their name, email address and message.
2. The browser performs basic input validation.
3. The form submits an HTTP POST request to the PHP application.
4. The backend validates and processes the submitted information.
5. The application determines whether demo or live mode is enabled.
6. In demo mode, a validation success message is displayed.
7. In live mode, PHPMailer attempts to send the message through Brevo SMTP.
8. The application displays the appropriate success or error notification.

## System Architecture

    User
      |
      v
    Responsive Contact Form
    HTML5 + CSS3 + JavaScript
      |
      v
    HTTP POST Request
      |
      v
    PHP Backend (sendemail.php)
      |
      v
    Server-Side Input Validation
      |
      v
    Application Mode
      |
      +------------------------+
      |                        |
      v                        v
    Demo Mode               Live Mode
      |                        |
    Validation              CSRF Validation
    Feedback                   |
      |                     Session Cooldown
      |                        |
      |                     PHPMailer
      |                        |
      |                     Brevo SMTP
      |                        |
      |                     Recipient Inbox
      |                        |
      +------------------------+
                  |
                  v
         User Feedback Interface

## Project Structure

    Email/
    ├── index.php
    ├── style.css
    ├── script.js
    ├── sendemail.php
    ├── config.example.php
    ├── .gitignore
    ├── README.md
    └── PHPMailer/ (required for live mode)

| File | Description |
|---|---|
| index.php | Main application interface and contact form |
| style.css | Responsive styling, layout and visual components |
| script.js | Interactive message character counter |
| sendemail.php | Server-side validation and optional SMTP processing |
| config.example.php | Example SMTP configuration template |
| .gitignore | Excludes credentials and unnecessary local files |
| README.md | Project documentation |
| PHPMailer/ | Third-party email delivery library |

The private config.php file is excluded from version control.

## Installation and Local Setup

### Prerequisites

- PHP 8.0 or later
- Modern web browser
- Git
- Visual Studio Code or another code editor
- PHPMailer library for live email delivery
- Brevo SMTP account for live email delivery

### Step 1: Clone the Repository

    git clone https://github.com/RoshanKhatiwada/PHP-based-email-sending.git

### Step 2: Navigate to the Project

    cd PHP-based-email-sending

### Step 3: Verify PHP Installation

    php -v

### Step 4: Start the Local Development Server

    php -S localhost:8000

### Step 5: Open the Application

Visit:

http://localhost:8000

The application automatically operates in demo mode if no private configuration is available.

To stop the development server, press Control + C.

## Configuring Live Email Delivery

### Step 1: Install PHPMailer

Download the library from its official repository:

https://github.com/PHPMailer/PHPMailer

Place the library inside the project directory, ensuring that the required PHPMailer source files are available.

### Step 2: Create a Private Configuration File

Copy the example configuration:

    cp config.example.php config.php

### Step 3: Configure SMTP Credentials

Update the private configuration file with the following settings:

| Configuration | Value |
|---|---|
| SMTP Host | smtp-relay.brevo.com |
| SMTP Username | Your Brevo SMTP login |
| SMTP Password | Your private Brevo SMTP key |
| SMTP Port | 587 |
| Sender Email | Your verified sender address |
| Recipient Email | Your destination email address |
| Demo Mode | false |

Port 587 uses STARTTLS, while port 465 uses implicit TLS.

Never publish actual SMTP credentials or passwords.

### Step 4: Test Email Delivery

Submit a message through the locally running application and check the recipient inbox and Brevo delivery logs.

Successful delivery depends on SMTP configuration, account activation, sender verification and network connectivity.

## Form Validation

The application validates submitted information before processing.

| Field | Validation |
|---|---|
| Full name | Required, maximum 100 characters |
| Email address | Required, valid email format, maximum 254 bytes on the server |
| Message | Required, maximum 5,000 characters |

The backend independently validates incoming requests rather than relying entirely on browser-side validation.

Invalid submissions display descriptive error messages without attempting email delivery.

## Security and Privacy

The application implements several security-conscious development practices:

- Private SMTP configuration excluded from version control
- Server-side input validation
- HTML output escaping
- Email address verification
- Input length restrictions
- CSRF token validation in live mode
- Basic session-based sending cooldown
- Generic public error messages
- Encrypted SMTP connection support
- Default demonstration mode
- No permanent application-level message storage in demo mode

Production deployment would require additional safeguards, including robust rate limiting, anti-spam protection, secure secret storage outside the public web directory, monitoring and HTTPS.

## User Interface

The application features a modern, minimalist design focused on usability and accessibility.

Design improvements include:

- Navy-and-white colour palette
- Modern typography
- Responsive two-column layout
- Custom SVG icons
- Clearly labelled input fields
- Interactive message character counter
- Styled submission notifications
- Demo and live mode indicators
- Mobile-friendly form layout
- Direct GitHub source code link

## Challenges and Solutions

| Challenge | Solution |
|---|---|
| Outdated interface | Redesigned the application using modern CSS |
| Invalid form submissions | Implemented browser-side and server-side validation |
| Exposed configuration risk | Separated private credentials from public source code |
| Missing PHPMailer dependencies | Implemented conditional library loading |
| SMTP hosting limitations | Added an independent public demo mode |
| Repeated email submissions | Added a session-based sending cooldown |
| Cross-site request risks | Implemented CSRF validation in live mode |
| Inconsistent user feedback | Introduced structured inline notifications |
| Mobile usability | Implemented responsive layouts and form controls |

## Deployment

The application is hosted on InfinityFree using PHP-enabled web hosting.

**Live application:**

https://roshan-khatiwada.site.je/Email/

**Source code:**

https://github.com/RoshanKhatiwada/PHP-based-email-sending

The public deployment uses demo mode to demonstrate the interface, backend validation and submission workflow without exposing private email credentials.

Only the following application files are required for the public demo:

- index.php
- style.css
- script.js
- sendemail.php

GitHub is used for source code management, version control and project documentation.

## Technical Skills Demonstrated

- Full-stack web development
- PHP backend programming
- SMTP email integration
- Third-party library integration
- HTML form development
- Responsive CSS design
- JavaScript DOM manipulation
- Client-server communication
- HTTP POST request handling
- Server-side input validation
- Session management
- CSRF protection
- Credential management
- Exception and error handling
- Application debugging
- Git and GitHub version control
- Web application deployment
- Security-conscious software development

## Testing

The application has been checked for:

- PHP syntax validity
- JavaScript syntax validity
- Desktop and mobile interface rendering
- Required field validation
- Invalid email handling
- Input length validation
- Demo form submission
- HTML output escaping
- Character counter functionality

Actual SMTP email delivery requires separate verification using valid credentials and an accessible mail server.

## Future Enhancements

- Brevo REST API integration
- CAPTCHA and anti-spam protection
- Asynchronous form submission
- Email attachment support
- Custom HTML email templates
- Automatic confirmation emails
- Database-backed message management
- Administrative dashboard
- Dark mode
- Automated unit and integration testing
- Production-level rate limiting and monitoring

## Author

**Roshan Khatiwada**

[GitHub Profile](https://github.com/RoshanKhatiwada)

## Project Purpose

This project was developed as part of my software development portfolio to demonstrate practical frontend and backend programming, email service integration, responsive interface design, form processing and security-conscious application development.

It also demonstrates my ability to modernise an existing application by improving its design, functionality, maintainability and deployment architecture.

## Acknowledgements

- [PHPMailer](https://github.com/PHPMailer/PHPMailer) – PHP email delivery library
- [Brevo](https://www.brevo.com/) – SMTP email service
- [InfinityFree](https://www.infinityfree.com/) – Web hosting platform
