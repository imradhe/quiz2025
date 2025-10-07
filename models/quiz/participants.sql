-- participants Table
CREATE TABLE participants (
    id VARCHAR(255) PRIMARY KEY,
    teamID VARCHAR(255),
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(10),
    dob DATE,
    class VARCHAR(255),
    school VARCHAR(255),
    homeTown VARCHAR(255),
    fatherName VARCHAR(255),
    status ENUM('verified', 'pending', 'deleted') DEFAULT 'pending',
    type ENUM('individual', 'school'),
    registeredAt DATETIME,
    verifiedAt DATETIME,
    verifiedBy VARCHAR(255)
); 

