CREATE DATABASE StudentData_DB;
 
CREATE TABLE StudentData_DB.Student_Info (
    id INT NOT NULL,
    userType INT NOT NULL,
    idnum VARCHAR(50) NOT NULL,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    program VARCHAR(50) NOT NULL,
    yearLevel INT NOT NULL,
    PRIMARY KEY (id)
);
 
 
 
INSERT INTO StudentData_DB.Student_Info VALUES (1, 1, "2021-100101", "Stephen", "Strange", "BS Information Technology", 2);
INSERT INTO StudentData_DB.Student_Info VALUES (2, 1, "2021-124156", "Tony", "Stark", "BS Computer Engineering", 2);
INSERT INTO StudentData_DB.Student_Info VALUES (3, 1, "2021-101987", "Steve", "Rogers", "BS Computer Science", 2);
INSERT INTO StudentData_DB.Student_Info VALUES (4, 1, "2021-109989", "Wanda", "Maximoff", "BS Psychology", 2);
INSERT INTO StudentData_DB.Student_Info VALUES (5, 1, "2021-108601", "Bruce", "Banner", "BS Information System", 2);
 
select * from StudentData_DB.Student_Info;