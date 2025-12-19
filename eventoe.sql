CREATE DATABASE IF NOT EXISTS eventoe;
USE eventoe;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('organizer', '1234');

-- EVENTS TABLE
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    event_date DATE,
    event_time TIME,
    location VARCHAR(100),
    max_participants INT
);

-- SAMPLE EVENT DATA
INSERT INTO events 
(title, description, event_date, event_time, location, max_participants)
VALUES
(
    'Open Ended Project Fair',
    'Final year students will showcase their projects',
    '2025-01-15',
    '10:00:00',
    'University Auditorium',
    100
);

