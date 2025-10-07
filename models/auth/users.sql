-- users Table
CREATE TABLE users (
    email VARCHAR(255) PRIMARY KEY NOT NULL,
    phone VARCHAR(10) NOT NULL,
    name VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'moderator', 'coordinator', 'user') DEFAULT 'user',
    status ENUM('verified', 'pending', 'deleted') DEFAULT 'pending'
);
 
