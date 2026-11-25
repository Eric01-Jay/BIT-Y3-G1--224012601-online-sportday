-- Online School Sports Day System (SSDS) — schema (3NF, InnoDB, utf8mb4)
-- Run first, then seed.sql.
CREATE DATABASE IF NOT EXISTS sports_day CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sports_day;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS schools;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','organizer','student') NOT NULL DEFAULT 'student',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE schools (
  school_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL UNIQUE,
  location      VARCHAR(120) NOT NULL,
  contact_email VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE events (
  event_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  school_id  INT UNSIGNED NOT NULL,
  title      VARCHAR(150) NOT NULL,
  event_date DATE NOT NULL,
  venue      VARCHAR(150) NOT NULL,
  CONSTRAINT fk_events_school FOREIGN KEY (school_id)
    REFERENCES schools(school_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_events_date (event_date)
) ENGINE=InnoDB;

CREATE TABLE registrations (
  reg_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id      INT UNSIGNED NOT NULL,
  student_name  VARCHAR(120) NOT NULL,
  class_name    VARCHAR(40)  NOT NULL,
  race_category VARCHAR(40)  NOT NULL,
  status        ENUM('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  CONSTRAINT fk_reg_event FOREIGN KEY (event_id)
    REFERENCES events(event_id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT uq_reg_once UNIQUE (event_id, student_name, race_category)
) ENGINE=InnoDB;
