-- PostgreSQL Database Dump
-- Converted from MySQL for SSkin Beauty Clinic v0.6
-- Generation Time: January 14, 2026
--
-- Changes:
-- - Converted MySQL to PostgreSQL syntax
-- - AUTO_INCREMENT → SERIAL
-- - INT types → INTEGER
-- - Engine and Charset declarations removed (PostgreSQL handles automatically)
-- - Added CASCADE for table drops
-- - TINYINT → SMALLINT
-- - DATETIME → TIMESTAMP
--
-- Database: edoc
--

-- ========================================================
-- IMPORTANT: Warnings "Table does not exist, skipping" are NORMAL
-- This happens on first run when tables don't exist yet.
-- The script will create all tables successfully after these warnings.
-- ========================================================

-- Drop tables if exist (with CASCADE for dependencies)
-- Note: You'll see warnings on first run - this is expected and safe
DROP TABLE IF EXISTS notifications CASCADE;
DROP TABLE IF EXISTS schedule CASCADE;
DROP TABLE IF EXISTS appointment CASCADE;
DROP TABLE IF EXISTS doctor CASCADE;
DROP TABLE IF EXISTS patient CASCADE;
DROP TABLE IF EXISTS specialties CASCADE;
DROP TABLE IF EXISTS webuser CASCADE;
DROP TABLE IF EXISTS admin CASCADE;

-- --------------------------------------------------------
-- Table structure for table "admin"
-- --------------------------------------------------------

CREATE TABLE admin (
  aemail VARCHAR(255) NOT NULL PRIMARY KEY,
  apassword VARCHAR(255) DEFAULT NULL
);

-- Dumping data for table admin
INSERT INTO admin (aemail, apassword) VALUES
('admin@edoc.com', '123');

-- --------------------------------------------------------
-- Table structure for table "appointment"
-- --------------------------------------------------------

CREATE TABLE appointment (
  appoid SERIAL PRIMARY KEY,
  pid INTEGER DEFAULT NULL,
  apponum INTEGER DEFAULT NULL,
  scheduleid INTEGER DEFAULT NULL,
  appodate DATE DEFAULT NULL,
  status VARCHAR(20) DEFAULT 'pending',
  req_docid INTEGER DEFAULT NULL,
  req_title VARCHAR(255) DEFAULT NULL,
  req_scheduledate DATE DEFAULT NULL,
  req_scheduletime TIME DEFAULT NULL,
  canceled_by VARCHAR(20) DEFAULT NULL,
  canceled_at TIMESTAMP DEFAULT NULL,
  cancel_reason VARCHAR(255) DEFAULT NULL
);

-- Create indexes for appointment
CREATE INDEX idx_appointment_pid ON appointment(pid);
CREATE INDEX idx_appointment_scheduleid ON appointment(scheduleid);

-- Dumping data for table appointment
-- Note: SERIAL auto-generates appoid, so we set it manually for id=1
INSERT INTO appointment (appoid, pid, apponum, scheduleid, appodate, status) VALUES
(1, 1, 1, 1, '2022-06-03', 'pending');

-- Reset sequence for appoid
SELECT setval('appointment_appoid_seq', (SELECT MAX(appoid) FROM appointment));

-- --------------------------------------------------------
-- Table structure for table "doctor"
-- --------------------------------------------------------

CREATE TABLE doctor (
  docid SERIAL PRIMARY KEY,
  docemail VARCHAR(255) DEFAULT NULL,
  docname VARCHAR(255) DEFAULT NULL,
  docpassword VARCHAR(255) DEFAULT NULL,
  docnic VARCHAR(15) DEFAULT NULL,
  doctel VARCHAR(15) DEFAULT NULL,
  specialties VARCHAR(255) DEFAULT NULL
);

-- Create index for doctor
CREATE INDEX idx_doctor_specialties ON doctor(specialties);

-- Dumping data for table doctor
INSERT INTO doctor (docid, docemail, docname, docpassword, docnic, doctel, specialties) VALUES
(1, 'doctor@edoc.com', 'Test Doctor', '123', '000000000', '0110000000', '1');

-- Reset sequence for docid
SELECT setval('doctor_docid_seq', (SELECT MAX(docid) FROM doctor));

-- --------------------------------------------------------
-- Table structure for table "patient"
-- --------------------------------------------------------

CREATE TABLE patient (
  pid SERIAL PRIMARY KEY,
  pemail VARCHAR(255) DEFAULT NULL,
  pname VARCHAR(255) DEFAULT NULL,
  ppassword VARCHAR(255) DEFAULT NULL,
  paddress VARCHAR(255) DEFAULT NULL,
  pnic VARCHAR(15) DEFAULT NULL,
  pdob DATE DEFAULT NULL,
  ptel VARCHAR(15) DEFAULT NULL
);

-- Dumping data for table patient
INSERT INTO patient (pid, pemail, pname, ppassword, paddress, pnic, pdob, ptel) VALUES
(1, 'patient@edoc.com', 'Test Patient', '123', 'Sri Lanka', '0000000000', '2000-01-01', '0120000000'),
(2, 'emhashenudara@gmail.com', 'Hashen Udara', '123', 'Sri Lanka', '0110000000', '2022-06-03', '0700000000');

-- Reset sequence for pid
SELECT setval('patient_pid_seq', (SELECT MAX(pid) FROM patient));

-- --------------------------------------------------------
-- Table structure for table "schedule"
-- --------------------------------------------------------

CREATE TABLE schedule (
  scheduleid SERIAL PRIMARY KEY,
  docid INTEGER DEFAULT NULL,
  title VARCHAR(255) DEFAULT NULL,
  scheduledate DATE DEFAULT NULL,
  scheduletime TIME DEFAULT NULL,
  nop INTEGER DEFAULT NULL,
  attendance_status VARCHAR(20) DEFAULT 'pending'
);

-- Create indexes for schedule
CREATE INDEX idx_schedule_docid ON schedule(docid);
CREATE INDEX idx_schedule_date ON schedule(scheduledate);
CREATE INDEX idx_schedule_attendance ON schedule(attendance_status);

-- Dumping data for table schedule
INSERT INTO schedule (scheduleid, docid, title, scheduledate, scheduletime, nop, attendance_status) VALUES
(1, 1, 'Test Session', '2050-01-01', '18:00:00', 50, 'pending'),
(2, 1, '1', '2022-06-10', '20:36:00', 1, 'pending'),
(3, 1, '12', '2022-06-10', '20:33:00', 1, 'pending'),
(4, 1, '1', '2022-06-10', '12:32:00', 1, 'pending'),
(5, 1, '1', '2022-06-10', '20:35:00', 1, 'pending'),
(6, 1, '12', '2022-06-10', '20:35:00', 1, 'pending'),
(7, 1, '1', '2022-06-24', '20:36:00', 1, 'pending'),
(8, 1, '12', '2022-06-10', '13:33:00', 1, 'pending');

-- Reset sequence for scheduleid
SELECT setval('schedule_scheduleid_seq', (SELECT MAX(scheduleid) FROM schedule));

-- --------------------------------------------------------
-- Table structure for table "specialties"
-- --------------------------------------------------------

CREATE TABLE specialties (
  id INTEGER NOT NULL PRIMARY KEY,
  sname VARCHAR(50) DEFAULT NULL
);

-- Dumping data for table specialties
-- Updated for SSkin Beauty Clinic Treatment Packages
INSERT INTO specialties (id, sname) VALUES
(1, 'Detox Bronzer Facial'),
(2, 'Brightening Meso'),
(3, 'Acne Glowing'),
(4, 'Acne Meso Lighten'),
(5, 'Detox Bronzer Korean'),
(6, 'Detox Face Hydration'),
(7, 'Miracle Bright'),
(8, 'Messo Bright Glow'),
(9, 'Cica Glow Bright'),
(10, 'Hydra Glow Bright'),
(11, 'Messo Needle Lighten'),
(12, 'Messo Needle Acne No Way');

-- --------------------------------------------------------
-- Table structure for table "notifications"
-- --------------------------------------------------------

CREATE TABLE notifications (
  id SERIAL PRIMARY KEY,
  recipient_email VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  link VARCHAR(255) DEFAULT NULL,
  is_read SMALLINT DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for notifications
CREATE INDEX idx_notifications_recipient ON notifications(recipient_email);
CREATE INDEX idx_notifications_is_read ON notifications(is_read);

-- --------------------------------------------------------
-- Table structure for table "webuser"
-- --------------------------------------------------------

CREATE TABLE webuser (
  email VARCHAR(255) NOT NULL PRIMARY KEY,
  usertype CHAR(1) DEFAULT NULL
);

-- Dumping data for table webuser
INSERT INTO webuser (email, usertype) VALUES
('admin@edoc.com', 'a'),
('doctor@edoc.com', 'd'),
('patient@edoc.com', 'p'),
('emhashenudara@gmail.com', 'p');

-- --------------------------------------------------------
-- Add Foreign Key Constraints (Optional - for data integrity)
-- --------------------------------------------------------

-- Uncomment these if you want referential integrity
-- ALTER TABLE appointment ADD CONSTRAINT fk_appointment_patient FOREIGN KEY (pid) REFERENCES patient(pid) ON DELETE CASCADE;
-- ALTER TABLE appointment ADD CONSTRAINT fk_appointment_schedule FOREIGN KEY (scheduleid) REFERENCES schedule(scheduleid) ON DELETE CASCADE;
-- ALTER TABLE schedule ADD CONSTRAINT fk_schedule_doctor FOREIGN KEY (docid) REFERENCES doctor(docid) ON DELETE CASCADE;

-- --------------------------------------------------------
-- Notes for PostgreSQL Users
-- --------------------------------------------------------

-- 1. PostgreSQL uses SERIAL for auto-increment (equivalent to AUTO_INCREMENT in MySQL)
-- 2. TINYINT(1) converted to SMALLINT (PostgreSQL doesn't have TINYINT)
-- 3. DATETIME converted to TIMESTAMP
-- 4. No need to specify ENGINE or CHARSET (PostgreSQL handles automatically)
-- 5. Backticks (`) removed - PostgreSQL uses double quotes or no quotes
-- 6. Sequences are auto-created with SERIAL and reset after INSERT
-- 7. Default encoding is UTF8 in PostgreSQL

-- End of PostgreSQL dump
