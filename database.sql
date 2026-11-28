CREATE DATABASE IF NOT EXISTS etts_fleet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE etts_fleet;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','manager','viewer') NOT NULL DEFAULT 'viewer',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vehicles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  registration VARCHAR(30) NOT NULL UNIQUE,
  vehicle_type VARCHAR(60) NOT NULL DEFAULT 'Car',
  driver_name VARCHAR(120) NULL,
  status ENUM('Moving','Parked','Offline') NOT NULL DEFAULT 'Parked',
  last_latitude DECIMAL(10,7) NULL,
  last_longitude DECIMAL(10,7) NULL,
  last_location VARCHAR(255) NULL,
  last_seen DATETIME NULL,
  device_imei VARCHAR(32) NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_vehicles_status (status),
  INDEX idx_vehicles_last_seen (last_seen)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trips (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehicle_id BIGINT UNSIGNED NOT NULL,
  started_at DATETIME NOT NULL,
  ended_at DATETIME NULL,
  start_latitude DECIMAL(10,7) NULL,
  start_longitude DECIMAL(10,7) NULL,
  end_latitude DECIMAL(10,7) NULL,
  end_longitude DECIMAL(10,7) NULL,
  distance_km DECIMAL(10,2) NULL,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
  INDEX idx_trips_started (started_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gps_positions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehicle_id BIGINT UNSIGNED NOT NULL,
  latitude DECIMAL(10,7) NOT NULL,
  longitude DECIMAL(10,7) NOT NULL,
  speed_kph DECIMAL(7,2) NOT NULL DEFAULT 0,
  recorded_at DATETIME NOT NULL,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
  INDEX idx_positions_vehicle_time (vehicle_id, recorded_at)
) ENGINE=InnoDB;
