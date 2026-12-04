# Online Student Registration Portal

**Academic project** for MCA Semester I — Rahul Singh (Roll No. 63)

A PHP + MySQL web application prototype for student account registration, application submission, application status tracking, and administrator review.

## Features
- Student registration and login
- Password hashing using PHP's `password_hash()`
- Session ID regeneration after login
- CSRF tokens for state-changing forms
- Prepared statements for database access
- Server-side validation and output escaping
- Student dashboard, application form, and status tracking
- Administrator dashboard for reviewing applications and changing status
- Audit trail for application status changes
- Responsive UI
- Demo seed script for a local administrator account
- Basic security headers and session cookie settings

## Requirements
- PHP 8.1+ with `pdo_mysql`
- MySQL 8+ or MariaDB 10.5+
- Apache/Nginx or PHP's built-in development server
- A local development environment such as XAMPP, WAMP, MAMP, or Laragon

## Setup (XAMPP example)
1. Install and start Apache and MySQL.
2. Copy this project folder into `htdocs`.
3. Create a database using phpMyAdmin or the MySQL CLI:
   ```sql
   CREATE DATABASE student_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. Copy `.env.example` to `.env` and set the database credentials.
   - The app reads `.env` itself; do not commit real credentials.
5. Import `database/schema.sql` into the `student_portal` database.
6. Open `http://localhost/student-registration-portal/public/`.

## Setup with PHP's built-in server
From the project root, configure `.env`, create/import the database schema, then run:
```bash
php -S 127.0.0.1:8000 -t public
```
Open `http://127.0.0.1:8000`.

## Create a demo administrator
After configuring `.env` and importing the schema, run:
```bash
php scripts/create_admin.php
```
The script reads `ADMIN_NAME`, `ADMIN_EMAIL`, and `ADMIN_PASSWORD` from `.env`.
Choose a strong password. The script will refuse to create an admin if the password is too short.
Do not use the demo credentials in production.

## Configuration
`.env.example` lists all required settings. For a real deployment:
- Set `APP_ENV=production`
- Use HTTPS
- Use a long, unique `APP_KEY`
- Use a least-privilege database account
- Disable public access to `scripts/` and config files at the web-server level
- Add rate limiting, email verification, password reset, monitoring, and automated backups before production use

## Roles and workflow
- Students can only view and update their own profile and applications.
- Administrators can view all applications and update status.
- Application statuses: `Draft`, `Submitted`, `Under Review`, `Action Required`, `Approved`, `Rejected`.
- Status changes are recorded in `application_status_history`.

## GitHub upload (manual)
1. Create a new empty repository named `student-registration-portal` on GitHub.
2. Do not add a README/license from GitHub if you already have these files.
3. In a terminal, open this project directory and run:
   ```bash
   git init
   git add .
   git commit -m "Build online student registration portal"
   git branch -M main
   git remote add origin https://github.com/YOUR_GITHUB_USERNAME/student-registration-portal.git
   git push -u origin main
   ```
4. Replace `YOUR_GITHUB_USERNAME` with your actual GitHub username.
5. Only after the repository exists, update the technical report's Repository / URL field to the real repository URL.

## Testing
Run:
```bash
php tests/static_checks.php
```
If PHP CLI is installed, also lint the PHP files:
```bash
find app public scripts tests -name '*.php' -print0 | xargs -0 -n1 php -l
```

## Important limitations
This is an academic prototype, not a production-ready admissions platform. Email verification, password reset, rate limiting, malware scanning for uploads, automated backup jobs, and deployment hardening are not included. Do not collect real sensitive student documents until these controls and applicable institutional policies are implemented.
