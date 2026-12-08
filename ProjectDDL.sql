/* CP3520 Databases DDL File
These are the SQL tables for Damir & Syed's group. The database is running in MySQL Workbench under "collegedb".
*/


CREATE TABLE students (
    S_ID INT UNIQUE AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Name VARCHAR(100) NOT NULL,
    Program VARCHAR(100) NOT NULL,
    Contact_Info VARCHAR(100) NOT NULL,
    GPA DECIMAL(3,2) NOT NULL,
    Enrollment_Status VARCHAR(50) NOT NULL
);

CREATE TABLE coop_coordinators (
    C_ID INT UNIQUE AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Name VARCHAR(100) NOT NULL,
    Location VARCHAR(100) NOT NULL,
    Contact_Info VARCHAR(100) NOT NULL
);

CREATE TABLE employers (
    E_ID INT UNIQUE AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Company_Name VARCHAR(100) NOT NULL,
    Location VARCHAR(100) NOT NULL,
    Contact_Info VARCHAR(100) NOT NULL,
    Activity_Status VARCHAR(50) NOT NULL,
    Sector VARCHAR(50) NOT NULL
);

CREATE TABLE positions (
    P_ID INT UNIQUE AUTO_INCREMENT PRIMARY KEY NOT NULL,
    E_ID INT NOT NULL,
    C_ID INT NOT NULL,
    Job_Title VARCHAR(100) NOT NULL,
    Location VARCHAR(100) NOT NULL,
    Openings INT NOT NULL,
    Status VARCHAR(50) NOT NULL,
    Salary NUMERIC (10, 2) NOT NULL,
    CONSTRAINT fk_pos_employ
        FOREIGN KEY (E_ID)
        REFERENCES employers(E_ID),
    CONSTRAINT fk_pos_coop
        FOREIGN KEY (C_ID)
        REFERENCES coop_coordinators(C_ID)
);

CREATE TABLE applications (
    A_ID INT UNIQUE AUTO_INCREMENT PRIMARY KEY NOT NULL,
    S_ID INT NOT NULL,
    C_ID INT NOT NULL,
    P_ID INT NOT NULL,
    Interview_Status VARCHAR(50) NOT NULL,
    Application_Status VARCHAR(50) NOT NULL,
    Date DATE NOT NULL,
    CONSTRAINT fk_app_student
        FOREIGN KEY (S_ID)
        REFERENCES students(S_ID),
    CONSTRAINT fk_app_coop
        FOREIGN KEY (C_ID)
        REFERENCES coop_coordinators(C_ID),
    CONSTRAINT fk_app_position
        FOREIGN KEY (P_ID)
        REFERENCES positions(P_ID)
);

CREATE TABLE work_terms (
    W_ID INT UNIQUE AUTO_INCREMENT PRIMARY KEY NOT NULL,
    S_ID INT NOT NULL,
    P_ID INT NOT NULL,
    Start_Date DATE NOT NULL,
    End_Date DATE NOT NULL,
    Evaluation VARCHAR(100) NOT NULL,
    Status VARCHAR(50) NOT NULL,
    CONSTRAINT fk_work_student
        FOREIGN KEY (S_ID)
        REFERENCES students(S_ID),
    CONSTRAINT fk_work_position
        FOREIGN KEY (P_ID)
        REFERENCES positions(P_ID)
);

INSERT INTO students
VALUES (1, "Sleve McDichael", "Computing Systems", "sleve@collegeemail.com", 3.0, "Active"),
		(2, "Lotte Skale", "Biomedical Systems", "lotte@collegeemail.com", 4.0, "Active"),
        (3, "Mike Truk", "Instrumentation", "mike@collegeemail.com", 2.0, "Active"),
        (4, "Harry Matey", "Chemical Systems", "harry@collegeemail.com", 3.5, "Inactive"),
        (5, "Todd Gonzales", "Computing Systems", "todd@collegeemail.com", 3.0, "Active");
        
INSERT INTO coop_coordinators
VALUES (1, "Ms. Frizzle", "Magic School, USA", "msfrizzle@email.com"),
		(2, "Jack Jackington", "St. John, NB", "jack@email.com");

INSERT INTO employers
VALUES (1, "Cars Inc.", "Gander, NL", "cars@emailprovider.com", "Active", "Automotive"),
		(2, "BiomedTronics", "Edmonton, AB", "biomed@emailprovider.com", "Active", "Medical"),
        (3, "AeroPlano", "Saskatoon, SK", "aero@emailprovider.com", "Inactive", "Aeronautical");
        
INSERT INTO positions
VALUES (1, 1, 1, "Auto Engineering Student", "Gander, NL", 1, "Open", 50000.00),
		(2, 1, 1, "Auto Apprentice", "Gander, NL", 1, "Closed", 40000.00),
		(3, 2, 1, "Biomed Student", "Edmonton, AB", 2, "Open", 60000.00),
        (4, 2, 1, "Lab Student", "Edmonton, AB", 2, "Open", 50000.00);
        
INSERT INTO applications
VALUES (1, 1, 1, 1, "Concluded", "Accepted", '2026-01-08'),
		(2, 2, 2, 3, "Ongoing", "Reviewing", '2026-03-01'),
        (3, 3, 1, 3, "Concluded", "Declined", '2026-03-04'),
        (4, 5, 2, 3, "Ongoing", "Reviewing", '2026-04-01');

INSERT INTO work_terms
VALUES (1, 1, 1, '2026-01-12', '2026-04-12', "Pass", "Ongoing"),
		(2, 2, 3, '2025-03-10', '2025-06-10', "Pass", "Concluded"),
        (3, 5, 2, '2025-01-06', '2025-04-10', "Fail", "Concluded");