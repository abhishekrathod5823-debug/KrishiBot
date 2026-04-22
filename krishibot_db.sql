-- ============================================
--  KrishiBot Database Setup
--  Run this in phpMyAdmin or MySQL terminal
-- ============================================

CREATE DATABASE IF NOT EXISTS krishibot_db;
USE krishibot_db;

CREATE TABLE IF NOT EXISTS proposals (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100)  NOT NULL,
    enroll_no   VARCHAR(50)   NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    branch      VARCHAR(100)  NOT NULL,
    team_size   VARCHAR(20)   NOT NULL,
    approach    TEXT          NOT NULL,
    submitted_at DATETIME     DEFAULT CURRENT_TIMESTAMP
);
