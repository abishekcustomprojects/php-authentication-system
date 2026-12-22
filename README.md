# PHP Authentication System

A secure user authentication system built using PHP and MySQL, featuring traditional email/password authentication and Google Sign-In.

## Features

- User registration and login
- Password hashing using PHP's `password_hash()`
- Password verification using `password_verify()`
- Google Sign-In integration
- Forgot password and password reset through email
- CSRF protection for form submissions
- Login rate limiting to prevent brute-force attacks
- Session ID regeneration after successful login
- Session invalidation after password changes
- Protected dashboard for authenticated users
- PDO prepared statements to help prevent SQL injection

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- Composer
- PHPMailer
- Google Identity Services

## Installation

### Prerequisites

- XAMPP (Apache, PHP, MySQL)
- Composer
- A Google Cloud project with Google Sign-In configured (optional)

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/abishekcustomprojects/php-authentication-system.git
   ```

2. Move into the project directory:

   ```bash
   cd php-authentication-system
   ```

3. Start Apache and MySQL using the XAMPP Control Panel.

4. Open phpMyAdmin at `http://localhost/phpmyadmin`.

5. Import `database.sql` to create the `login_system` database and its tables.

6. Create `db.php` using your local database credentials.

7. Create `mail_config.php` and configure your Gmail SMTP settings using a Google App Password.

8. Install PHP dependencies:

   ```bash
   composer install
   ```

9. Configure your Google Client ID for Google Sign-In (optional).

10. Open the application:

    ```text
    http://localhost/php-authentication-system/
    ```

### Configuration

The following files contain local configuration and should not be committed:

- `db.php` – Database connection settings.
- `mail_config.php` – Gmail SMTP credentials.

Use `mail_config.example.php` as a reference for configuring email settings.

## Security

This project implements multiple security measures, including password hashing, CSRF token validation, prepared SQL statements, rate limiting, and session invalidation.
