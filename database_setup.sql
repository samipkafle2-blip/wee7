-- Student Grade Portal Database Setup
-- Execute these queries in phpMyAdmin SQL tab

-- Create database
CREATE DATABASE IF NOT EXISTS student_grade_portal;
USE student_grade_portal;

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

