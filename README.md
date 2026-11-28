# ETTS Vehicle Tracking & Fleet Management

A PHP, MySQL, HTML, CSS and JavaScript starter application for Eagle Tech and Trading Solutions (PVT) LTD.

## Features
- Responsive fleet dashboard and vehicle status overview
- Live map using Leaflet and OpenStreetMap
- Vehicle list with search and status filters
- PHP/MySQL API endpoint for GPS device location updates
- Session-based administrator login and password hashing
- SQL schema and setup instructions

## Requirements
- PHP 8.1+ with PDO MySQL
- MySQL 8.0+ or MariaDB 10.5+
- Apache/Nginx hosting with HTTPS

## Installation
1. Upload the project files to your hosting document root.
2. Create a MySQL database and import `database/schema.sql`.
3. Copy `config/config.example.php` to `config/config.php` and set database credentials and a long random GPS API key.
4. Set the `APP_URL` and timezone in the config.
5. Create an administrator using the one-time CLI command described in `README.md` (see Admin account section).
6. Point your GPS tracker/server integration to `api/location.php` using the `X-API-Key` header.
7. Serve the site over HTTPS and restrict access to the config directory.

## Admin account
Generate a password hash with `php -r "echo password_hash('YOUR-STRONG-PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"` and insert a user:
`INSERT INTO users (name,email,password_hash,role) VALUES ('Administrator','admin@example.com','PASTE_HASH_HERE','admin');`

## GPS payload
Send a POST request to `/api/location.php` with JSON: `{"imei":"356000000000001","latitude":24.8607,"longitude":67.0011,"speed":42,"ignition":true}` and header `X-API-Key: YOUR_CONFIGURED_KEY`.

This repository provides the application foundation. GPS hardware must be configured to send compatible location updates; demo vehicles are clearly marked and are not real-time device data.