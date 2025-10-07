-- results Table
CREATE TABLE results (
    round ENUM('screeningTest', 'preliminary', 'semiFinals', 'finals'),
    teamId VARCHAR(255),
    position ENUM('1st', '2nd', '3rd', 'qualified', 'disqualified')
);
 
 