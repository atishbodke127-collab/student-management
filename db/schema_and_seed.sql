-- Schema + seed for Student Management System
-- Run this file in MySQL to create the database and seed initial data.

DROP DATABASE IF EXISTS student_management_system;
CREATE DATABASE student_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE student_management_system;

-- login_tbl: students and general users
CREATE TABLE IF NOT EXISTS login_tbl (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  student_name VARCHAR(255),
  course VARCHAR(100),
  batch_number VARCHAR(50),
  gender VARCHAR(20),
  dob DATE,
  nic VARCHAR(50),
  email VARCHAR(255),
  contact VARCHAR(50),
  awarding_uni VARCHAR(255),
  uni_number VARCHAR(100),
  lec VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- admin users
CREATE TABLE IF NOT EXISTS admin_login_tbl (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(255),
  role VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- lecturers
CREATE TABLE IF NOT EXISTS lecturers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(255),
  email VARCHAR(255),
  department VARCHAR(255),
  dob DATE,
  nic VARCHAR(50),
  contact VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- courses
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(255) NOT NULL,
  course_code VARCHAR(50) DEFAULT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- batches
CREATE TABLE IF NOT EXISTS batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course VARCHAR(100),
  batch_number VARCHAR(50),
  start_date DATE,
  end_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- assignment schedule
CREATE TABLE IF NOT EXISTS assignment_schedule (
  id INT AUTO_INCREMENT PRIMARY KEY,
  module_name VARCHAR(255),
  module_code VARCHAR(50),
  assignment_name VARCHAR(255),
  course VARCHAR(100),
  batch_number VARCHAR(50),
  date_of_submit DATE,
  allow_submission TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- assignments (submitted files)
CREATE TABLE IF NOT EXISTS assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  module_name VARCHAR(255),
  assignment_name VARCHAR(255),
  batch_number VARCHAR(50),
  username VARCHAR(100),
  file_path VARCHAR(1024),
  module_code VARCHAR(50),
  results VARCHAR(255),
  feedback TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- course modules
CREATE TABLE IF NOT EXISTS course_modules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course VARCHAR(255),
  module_name VARCHAR(255),
  module_code VARCHAR(50),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- seed: admin, lecturer, course, batch, student, modules, assignment schedule
INSERT INTO admin_login_tbl (username, password, name, role) VALUES
  ('admin', 'admin123', 'Admin User', 'admin');

INSERT INTO lecturers (username, password, name, email, department) VALUES
  ('lec1', 'lecpass', 'Lecturer One', 'lec1@example.com', 'Computer Science');

INSERT INTO courses (course_name, course_code, description) VALUES
  ('SampleCourse', 'SC101', 'A sample course used for testing.');

INSERT INTO batches (course, batch_number, start_date) VALUES
  ('SampleCourse', 'B001', CURDATE());

INSERT INTO login_tbl (username, password, student_name, course, batch_number, email) VALUES
  ('testuser', 'testpassword', 'Test Student', 'SampleCourse', 'B001', 'student@example.com');

INSERT INTO course_modules (course, module_name, module_code) VALUES
  ('SampleCourse', 'Networking', 'NET101'),
  ('SampleCourse', 'Databases', 'DB101');

INSERT INTO assignment_schedule (module_name, module_code, assignment_name, course, batch_number, date_of_submit, allow_submission) VALUES
  ('Networking', 'NET101', 'Assignment 1', 'SampleCourse', 'B001', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 1),
  ('Databases', 'DB101', 'Assignment 1', 'SampleCourse', 'B001', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 1);

-- optional sample submission (no real file)
INSERT INTO assignments (module_name, assignment_name, batch_number, username, file_path, module_code) VALUES
  ('Networking', 'Assignment 1', 'B001', 'testuser', '/AssignmentSection/submission/uploads/test_submission.pdf', 'NET101');

-- done

SELECT 'SEED_COMPLETE' AS status;
