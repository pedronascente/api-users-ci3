CREATE DATABASE IF NOT EXISTS ci3 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE ci3;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(255)
);

INSERT INTO users VALUES (
  NULL,
  'Admin',
  'admin@email.com',
  SHA2('123456', 256)
);
