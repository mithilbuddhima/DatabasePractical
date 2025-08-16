
CREATE DATABASE student;

USE student;

CREATE TABLE Stud (
    StID INT PRIMARY KEY,
    StName VARCHAR(100),
    StAdd VARCHAR(255),
    DOB DATE,
    Sex VARCHAR(10),
    TelNo VARCHAR(15)
);
