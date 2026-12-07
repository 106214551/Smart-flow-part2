-- eoi.sql: Expression of Interest table for Smart-flow (Group G02)
-- Author: Rabee
-- Identical to the CREATE TABLE in process_eoi.php; keep the two in sync.

CREATE TABLE IF NOT EXISTS eoi (
    EOInumber INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jobref CHAR(5) NOT NULL,
    firstname VARCHAR(20) NOT NULL,
    lastname VARCHAR(20) NOT NULL,
    DOB DATE NOT NULL,
    gender ENUM('male','female') NOT NULL,
    street VARCHAR(255) NOT NULL,
    suburb VARCHAR(255) NOT NULL,
    state ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
    postcode CHAR(4) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    skills VARCHAR(255) NOT NULL DEFAULT '',
    otherskills TEXT,
    status ENUM('New','Current','Final') NOT NULL DEFAULT 'New'
);