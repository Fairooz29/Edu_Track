-- ============================================
-- EduTrack Database Setup Script (Merged Schema)
-- Run this in phpMyAdmin or MySQL CLI
-- Combines Member 1's auth fields (full_name, student_id)
-- with Member 2's assignment status/priority design
-- ============================================

CREATE DATABASE IF NOT EXISTS edu_track;
USE edu_track;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    student_id VARCHAR(20)  NOT NULL UNIQUE,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL
);

-- Assignments table
CREATE TABLE IF NOT EXISTS assignments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    title       VARCHAR(255) NOT NULL,
    subject     VARCHAR(100) NOT NULL,
    description TEXT,
    deadline    DATE NOT NULL,
    priority    ENUM('High', 'Medium', 'Low') NOT NULL DEFAULT 'Medium',
    status      ENUM('Not Started', 'In Progress', 'Completed') NOT NULL DEFAULT 'Not Started',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
