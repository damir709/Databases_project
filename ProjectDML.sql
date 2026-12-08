/* CP3520 Databases DML File
These are the SQL tables for Damir & Syed's group. The database is running in MySQL Workbench under "collegedb".
*/

-- Student-related queries
-- Find all open positions for jobs, and show the company
SELECT p.Job_Title, p.Location, p.Openings, p.Status, p.Salary, e.Company_Name
FROM positions p
JOIN employers e
	ON p.E_ID = e.E_ID
WHERE p.Status = "Open";

-- Show the workterms a student has participated in
SELECT s.Name, p.Job_Title, w.Start_Date, w.End_Date, w.Status, w.Evaluation
FROM students s
JOIN work_terms w
    ON s.S_ID = w.S_ID
JOIN positions p
    ON w.P_ID = p.P_ID;

-- Sample of student submitting a new application
-- Lotte Skale is applying for the Lab Student position
INSERT INTO applications (S_ID, C_ID, P_ID, Interview_Status, Application_Status, Date)
VALUES (2, 1, 4, "Pending", "Waiting", CURDATE());

-- Show the top 5 students who have above a 3.0 GPA
SELECT * FROM students
WHERE GPA > 3.0
LIMIT 5;

-- Employer-related queries
-- Show employers which students who have applied to their positions, and the application status
SELECT s.Name, e.Company_Name, p.Job_Title, a.Application_Status
FROM students s
JOIN applications a
    ON s.S_ID = a.S_ID
JOIN positions p
    ON a.P_ID = p.P_ID
JOIN employers e
    ON p.E_ID = e.E_ID;
    
-- Show students currently on work term
SELECT s.Name, p.Job_Title, w.Start_Date, w.End_Date
FROM students s
JOIN work_terms w
    ON s.S_ID = w.S_ID
JOIN positions p
    ON w.P_ID = p.P_ID
WHERE w.Status = 'Ongoing';

-- Counting the number of applications per position
SELECT p.Job_Title, COUNT(a.A_ID) AS Number_of_Applications
FROM positions p
LEFT JOIN applications a
    ON p.P_ID = a.P_ID
GROUP BY p.P_ID, p.Job_Title;

-- Sample of employer adding a new job position
-- Cars Inc. is adding a new tech position, involving the coop-coordinator Jack
INSERT INTO positions (E_ID, C_ID, Job_Title, Location, Openings, Status, Salary)
VALUES ( 1, 2, "Auto Tech", "St. John's, NL", 1, "Active", 50000.00);

-- Coop Coordinator related queries
-- How many positions is each coop coordinator currently managing?
SELECT c.Name, COUNT(p.P_ID) AS Positions_Managed
FROM coop_coordinators c
JOIN positions p
    ON c.C_ID = p.C_ID
GROUP BY c.C_ID, c.Name;

-- How many applications has each coordinator seen?
SELECT c.Name, COUNT(a.A_ID) AS Applications_Processed
FROM coop_coordinators c
JOIN applications a
    ON c.C_ID = a.C_ID
GROUP BY c.C_ID, c.Name;

-- Which coordinator has the highest acceptance rate?
SELECT c.Name, COUNT(*) AS Accepted_Applications
FROM coop_coordinators c
JOIN applications a
    ON c.C_ID = a.C_ID
WHERE a.Application_Status = 'Accepted'
GROUP BY c.C_ID, c.Name;

--

-- Report queries
-- What is the number of completed work terms per program?
SELECT s.Program, COUNT(*) AS Completed_WorkTerms
FROM students s
JOIN work_terms w
    ON s.S_ID = w.S_ID
WHERE w.Status = 'Concluded'
GROUP BY s.Program;

-- What is the average salary of each student?
SELECT s.Name, AVG(p.Salary) AS Average_Salary
FROM students s
JOIN work_terms w
    ON s.S_ID = w.S_ID
JOIN positions p
    ON w.P_ID = p.P_ID
GROUP BY s.S_ID, s.Name;

