<!-- Students index file
To write to the database, include the config file -->
<?php
require_once("../config/database.php");

//For now, assume the student's ID is a static number.
$studentID = 1;

// Available positions query
$positionsQuery = "
SELECT
    p.P_ID,
    p.Job_Title,
    e.Company_Name,
    p.Location,
    p.Salary
FROM Positions p
JOIN Employers e ON p.E_ID = e.E_ID
WHERE p.Status = 'Open'
";

$positions = $pdo->query($positionsQuery);

// Student applications query
$applicationsQuery = "
SELECT
    p.Job_Title,
    e.Company_Name,
    a.Application_Status,
    a.Interview_Status
FROM Applications a
JOIN Positions p ON a.P_ID = p.P_ID
JOIN Employers e ON p.E_ID = e.E_ID
WHERE a.S_ID = $studentID
";

$applications = $pdo->query($applicationsQuery);

// Work terms query
$workTermsQuery = "
SELECT
    e.Company_Name,
    p.Job_Title,
    w.Start_Date,
    w.End_Date,
    w.Evaluation
FROM work_terms w
JOIN positions p
    ON w.P_ID = p.P_ID
JOIN employers e
    ON p.E_ID = e.E_ID
WHERE w.S_ID = $studentID
";

$workTerms = $pdo->query($workTermsQuery);
?>
<!-- HTML to display each of the tables
 For each query, display the data fields that are relevant, and fetch the corresponding rows -->
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>

<h1>Student Dashboard</h1>

<h2>Available Positions</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Position</th>
    <th>Company</th>
    <th>Location</th>
    <th>Salary</th>
</tr>

<?php while($row = $positions->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td><?= $row['P_ID']; ?></td>
    <td><?= $row['Job_Title']; ?></td>
    <td><?= $row['Company_Name']; ?></td>
    <td><?= $row['Location']; ?></td>
    <td>$<?= $row['Salary']; ?></td>
</tr>
<?php endwhile; ?>

</table>

<h2>My Applications</h2>

<table border="1">
<tr>
    <th>Position</th>
    <th>Company</th>
    <th>Application Status</th>
    <th>Interview Status</th>
</tr>

<?php while($row = $applications->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td><?= $row['Job_Title']; ?></td>
    <td><?= $row['Company_Name']; ?></td>
    <td><?= $row['Application_Status']; ?></td>
    <td><?= $row['Interview_Status']; ?></td>
</tr>
<?php endwhile; ?>

</table>

<h2>My Work Terms</h2>

<table border="1">
<tr>
    <th>Employer</th>
    <th>Position</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Rating</th>
</tr>

<?php while($row = $workTerms->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
   <td><?= $row['Company_Name']; ?></td>
   <td><?= $row['Job_Title']; ?></td>
   <td><?= $row['Start_Date']; ?></td>
   <td><?= $row['End_Date']; ?></td>
   <td><?= $row['Evaluation']; ?></td>
   </tr>
<?php endwhile; ?>

</table>

</body>
</html>
