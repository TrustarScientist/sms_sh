-- Sample DB schema for maasweb25 starter
CREATE DATABASE IF NOT EXISTS maas_school_db;
USE maas_school_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  full_name VARCHAR(255),
  class VARCHAR(50),
  parent_name VARCHAR(255),
  gender VARCHAR(10),
  dob DATE,
  contact VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (full_name, class, parent_name) VALUES ('Sample Student', 'JSS1', 'Mr Parent');
