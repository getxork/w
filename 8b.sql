CREATE DATABASE weblab;
USE weblab;

CREATE TABLE students (
  usn VARCHAR(10) PRIMARY KEY,
  name VARCHAR(30),
  marks INT
);

INSERT INTO students VALUES
('CS001', 'Ravi', 78),
('CS002', 'Asha', 92),
('CS003', 'Kiran', 65),
('CS004', 'Divya', 85);
