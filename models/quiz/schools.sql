-- schools Table
CREATE TABLE schools (
    id VARCHAR(255) PRIMARY KEY,
    name VARCHAR(255),
    moderatorEmail VARCHAR(255),
    city VARCHAR(255),
    coordinatorEmail VARCHAR(255),
    createdAt DATETIME,
    updatedAt DATETIME,
    status ENUM('verified', 'pending', 'deleted') DEFAULT 'pending'
);