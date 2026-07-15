-- ============================================
-- Community Service Activity Management System
-- Database: community_service_db
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS community_service_db;
USE community_service_db;

-- ============================================
-- Table: volunteers
-- ============================================

CREATE TABLE volunteers (
    volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    department VARCHAR(100) NOT NULL,
    year INT NOT NULL
);

-- ============================================
-- Table: activities
-- ============================================

CREATE TABLE activities (
    activity_id INT AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    activity_date DATE NOT NULL,
    location VARCHAR(150) NOT NULL
);

-- ============================================
-- Table: participation
-- ============================================

CREATE TABLE participation (
    participation_id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id INT NOT NULL,
    activity_id INT NOT NULL,
    status ENUM('Registered','Attended','Completed') DEFAULT 'Registered',

    CONSTRAINT fk_volunteer
        FOREIGN KEY (volunteer_id)
        REFERENCES volunteers(volunteer_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_activity
        FOREIGN KEY (activity_id)
        REFERENCES activities(activity_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ============================================
-- Sample Data (Optional)
-- ============================================

INSERT INTO volunteers (name, email, phone, department, year) VALUES
('Aishwarya S', 'aishwarya@gmail.com', '9876543210', 'Information Technology', 3),
('Rahul Kumar', 'rahul@gmail.com', '9876543211', 'Computer Science', 2),
('Priya Sharma', 'priya@gmail.com', '9876543212', 'Electronics', 4);

INSERT INTO activities (activity_name, description, activity_date, location) VALUES
('Beach Cleaning', 'Community beach cleaning drive', '2026-08-20', 'Marina Beach'),
('Tree Plantation', 'Planting saplings around the campus', '2026-09-05', 'College Campus'),
('Blood Donation Camp', 'Blood donation awareness and donation drive', '2026-09-18', 'City Hospital');

INSERT INTO participation (volunteer_id, activity_id, status) VALUES
(1, 1, 'Completed'),
(2, 2, 'Attended'),
(3, 3, 'Registered');

-- ============================================
-- Test Queries
-- ============================================

SELECT * FROM volunteers;
SELECT * FROM activities;
SELECT * FROM participation;

SELECT
    p.participation_id,
    v.name AS volunteer_name,
    a.activity_name,
    p.status
FROM participation p
INNER JOIN volunteers v
ON p.volunteer_id = v.volunteer_id
INNER JOIN activities a
ON p.activity_id = a.activity_id;