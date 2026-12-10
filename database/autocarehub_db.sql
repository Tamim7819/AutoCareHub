-- =====================================================================
-- AutoCareHub: database schema (Phase 1)
-- Import via phpMyAdmin -> Import. Safe to import on a fresh server.
-- Engine: InnoDB (needed for foreign keys). Charset: utf8mb4.
-- =====================================================================
CREATE DATABASE IF NOT EXISTS autocarehub_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autocarehub_db;

-- 1. users --------------------------------------------------------------
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,           -- result of password_hash()
  phone         VARCHAR(20)  NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

-- 2. service_types (lookup table used by service records AND reminders) --
CREATE TABLE service_types (
  id           SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(60) NOT NULL,
  for_reminder TINYINT(1)  NOT NULL DEFAULT 1,   -- 1 = can be chosen as a reminder category
  PRIMARY KEY (id),
  CONSTRAINT uq_service_types_name UNIQUE (name)
) ENGINE=InnoDB;

-- 3. cars -----------------------------------------------------------------
CREATE TABLE cars (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id             INT UNSIGNED NOT NULL,
  brand               VARCHAR(50)  NOT NULL,
  model               VARCHAR(50)  NOT NULL,
  manufacturing_year  SMALLINT UNSIGNED NOT NULL,
  registration_number VARCHAR(30)  NOT NULL,
  vehicle_type        ENUM('Sedan','Hatchback','SUV','Microbus','Pickup','Motorcycle','Other') NOT NULL DEFAULT 'Sedan',
  current_mileage     INT UNSIGNED NOT NULL DEFAULT 0,
  created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  -- unique per owner, not globally (a sold car may be re-registered by the new owner)
  CONSTRAINT uq_cars_user_registration UNIQUE (user_id, registration_number),
  CONSTRAINT fk_cars_user FOREIGN KEY (user_id) REFERENCES users (id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. service_records --------------------------------------------------------
CREATE TABLE service_records (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  car_id          INT UNSIGNED NOT NULL,
  service_type_id SMALLINT UNSIGNED NOT NULL,
  service_date    DATE NOT NULL,
  cost            DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  mileage         INT UNSIGNED NULL,
  description     VARCHAR(255) NULL,
  notes           TEXT NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_service_car_date (car_id, service_date),
  INDEX idx_service_date (service_date),          -- monthly expense report
  CONSTRAINT chk_service_cost CHECK (cost >= 0),
  CONSTRAINT fk_service_car FOREIGN KEY (car_id) REFERENCES cars (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_service_type FOREIGN KEY (service_type_id) REFERENCES service_types (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. maintenance_reminders ----------------------------------------------------
-- The status (Upcoming / Due Soon / Overdue / Completed) is NOT stored.
-- It is calculated from due_date and is_completed, so it never goes stale.
CREATE TABLE maintenance_reminders (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  car_id          INT UNSIGNED NOT NULL,
  service_type_id SMALLINT UNSIGNED NOT NULL,
  due_date        DATE NOT NULL,
  notes           VARCHAR(255) NULL,
  is_completed    TINYINT(1) NOT NULL DEFAULT 0,
  completed_at    DATETIME NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_reminder_car_due (car_id, due_date),
  INDEX idx_reminder_status (is_completed, due_date),
  CONSTRAINT fk_reminder_car FOREIGN KEY (car_id) REFERENCES cars (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_reminder_type FOREIGN KEY (service_type_id) REFERENCES service_types (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Reference data (not demo data): the dropdown options ----------------------
INSERT INTO service_types (name, for_reminder) VALUES
  ('Engine Oil Change', 1),
  ('Tyre Maintenance',  1),
  ('Battery Check',     1),
  ('Brake Inspection',  1),
  ('General Servicing', 1),
  ('Repair',            0),
  ('Other',             0);
