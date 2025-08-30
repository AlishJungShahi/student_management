# Student Information System (SIS) - PHP

A lightweight PHP + MySQL CRUD web app that mirrors a simple SIS admin panel.
Designed to be deployed on AWS (EC2 + RDS + ALB + Auto Scaling + Secrets Manager).

## Quick start (local)
1) Create DB and tables:
   - Import `db_schema.sql` into MySQL.
2) Run with XAMPP/LAMP: place files into `htdocs/sis-php` (or `/var/www/html/sis-php`).
3) Visit `http://localhost/sis-php/login.php`
   - Default admin: **admin / password** (change via Users page).

## Configure DB (AWS-friendly)
Set environment variables on the web server (e.g., in Apache envvars or systemd):
- `DB_HOST` = RDS endpoint
- `DB_NAME` = student_db
- `DB_USER` = <db user>
- `DB_PASS` = <db pass>

## AWS Secrets Manager (recommended)
At instance boot, fetch the secret and export it to env vars so PHP can read them
(see assignment guide).

## Pages
- login.php, logout.php
- dashboard.php
- students.php, student_form.php, student_delete.php
- departments.php, dept_delete.php
- courses.php, course_delete.php
- users.php
- settings.php
- partials/header.php, partials/footer.php

## Security notes
- Uses prepared statements and password hashing.
- Basic CSRF token on POST forms.
- Place app servers in private subnets behind an ALB; DB never public.
