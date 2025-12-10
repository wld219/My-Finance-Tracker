# Budget Tracker – README

## Overview
This is a simple PHP-based Budget Tracker application that supports user registration, login, transaction tracking, and profile management.  
The project is designed to run on both:

- **Local Development** using XAMPP  
- **Production Deployment** on **AWS Lightsail (LAMP Stack)**

The project uses **PDO**, **sessions**, and a clean configuration system that automatically switches between local and production settings.

---

## Project Structure
```
my-tracker/
│── index.php
│── login.php
│── register.php
│── logout.php
│── config.php              (local development config)
│── config-lightsail.php    (production config)
│── assets/                 (CSS, JS, images)
│── components/             (shared page components)
│── pages/                  (dashboard and additional pages)
└── database-lightsail.sql  (database schema)
```

---

# Local Setup (XAMPP)

### 1. Move project into htdocs
Place the folder here:

```
C:\xampp\htdocs\my-tracker\
```

### 2. Start Apache + MySQL
Open XAMPP Control Panel → Start:

- Apache  
- MySQL  

### 3. Create the database
Open phpMyAdmin → Run:

```sql
CREATE DATABASE budget_tracker;
```

Import `database-lightsail.sql` if needed.

### 4. Open the app
Visit:

```
http://localhost/my-tracker/
```

---

# AWS Lightsail Deployment

### 1. Upload project to `/var/www/html/`
Replace the default Apache document root with this project.

### 2. Update `config-lightsail.php`
This file stores your real production settings (database, base URL, logging, etc.).

### 3. Create the production database
SSH into Lightsail and run:

```bash
mysql -u root -p
CREATE DATABASE budget_tracker;
```

Then import:

```bash
mysql -u root -p budget_tracker < database-lightsail.sql
```

### 4. Visit your live URL
Example:

```
http://44.215.107.36/
```

---

# Session System Explanation
To avoid PHP warnings, **sessions are not started in the config files**.

Instead:

- Pages like `index.php`, `login.php`, etc. start the session.
- `config.php` and `config-lightsail.php` NEVER call `session_start()`.

This ensures compatibility on both local and production servers.

---

# Features
- User Registration  
- User Login / Logout  
- CSRF token protection  
- Create, edit, delete transactions  
- Income/expense categories  
- Mobile-friendly UI  
- Designed for both local and production environments  

---

# Requirements
- PHP 8.0+  
- MySQL / MariaDB  
- Apache (via XAMPP or Lightsail LAMP stack)

---

# Support
If you need help configuring, deploying, or extending this project, feel free to reach out or request additional documentation.
