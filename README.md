# Island Brew Cafe
Final project - HTML, CSS, JavaScript/jQuery, PHP, MySQL, Bootstrap 5.

## Features
- Login/registration (bcrypt hashing, prepared statements, CSRF tokens, session regeneration)
- All pages protected: visitors are redirected to login.php
- Contact form saved to MySQL; admin inbox (admin_messages.php)
- Full CRUD on the menu (admin only)
- Responsive Bootstrap layout, dark mode, tooltips, animations, filters, form validation

## Run locally
1. Install XAMPP/LocalWP, copy this folder into htdocs.
2. Create database `island_brew` in phpMyAdmin and import `sql/schema.sql`.
3. Edit `includes/config.php` if your DB user/password differ.
4. Open http://localhost/island-brew/ and **register - the first account becomes the admin**.
