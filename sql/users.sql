-- users.sql | Sara | Manager login accounts
-- Login for the marker: username admin, password admin
-- The password column holds a hash made with PHP's password_hash, never the plain password.

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password) VALUES
('admin', '$2y$10$72IX1MbtIywYqvVsVivslOABzES4kUPQU5R0sLM7UVZE.gw0E6v9W');
