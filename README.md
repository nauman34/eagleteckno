# ETTS Vehicle Tracking & Fleet Management

A responsive vehicle and fleet dashboard starter for **Eagle Tech and Trading Solutions (Pvt) Ltd.** Built with PHP, HTML, CSS, JavaScript, MySQL, Leaflet and OpenStreetMap. Includes ETTS logo artwork at `assets/img/logo.svg`.

## Included
- Fleet overview with vehicle status cards
- Karachi sample vehicle map using Leaflet / OpenStreetMap
- Vehicle list, search and status filtering
- CSV report export
- Add-vehicle demo form
- PHP JSON endpoint and PDO database helper
- MySQL schema for users, vehicles, trips and GPS positions

## Hosting setup
1. Use PHP 8.1+ with PDO MySQL and MySQL/MariaDB.
2. Upload the project contents to your hosting account's `public_html` (or the domain document root).
3. Create a MySQL database and import `database.sql` using phpMyAdmin.
4. Copy `api/config.php` to `api/config.local.php` and enter the database credentials. The local file is excluded by `.gitignore`; do not publish production passwords.
5. Open the domain over HTTPS.

## Important
The dashboard currently displays sample data from `assets/js/app.js`. The PHP vehicles endpoint is a starter API and is not yet connected to the dashboard UI. The map markers are illustrative Karachi coordinates, not live GPS tracking.

To enable real-time tracking, configure the GPS devices and their server/listener, authenticate device messages, map each device IMEI to a vehicle, store incoming coordinates in MySQL, and connect the frontend to the API or a secure real-time update service.

## Production security
Before public launch, add login/session handling, role-based access control, CSRF protection, input validation, API authentication, rate limiting, audit logs, secure secrets management, backups and location-data retention controls.
