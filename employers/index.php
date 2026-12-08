<!-- Employers index file
To write to the database, include the config file -->
<?php
require_once("../config/database.php");

//Same as students, assume this number is a static number.
$employerID = 1;

//Available positions query
$positionsQuery = "
SELECT
    P_ID,
    Job_Title,
    Openings,
    Status
FROM Positions
WHERE E_ID = $employerID
";

$positions = $pdo->query($positionsQuery);

//Potential applicants query
$applicantsQuery = "
SELECT
    s.Name,
    p.Job_Title,
    a.Application_Status,
    a.Interview_Status
FROM Applications a
JOIN Students s
    ON a.S_ID = s.S_ID
JOIN Positions p
    ON a.P_ID = p.P_ID
WHERE p.E_ID = $employerID
";

$applicants = $pdo->query($applicantsQuery);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employer Dashboard</title>
</head>
<body>

<h1>Employer Dashboard</h1>

<h2>My Positions</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Position</th>
    <th>Openings</th>
    <th>Status</th>
</tr>

<?php while($row = $positions->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td><?= $row['P_ID']; ?></td>
    <td><?= $row['Job_Title']; ?></td>
    <td><?= $row['Openings']; ?></td>
    <td><?= $row['Status']; ?></td>
</tr>
<?php endwhile; ?>

</table>

<h2>Applicants</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Position</th>
    <th>Application Status</th>
    <th>Interview Status</th>
</tr>

<?php while($row = $applicants->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td><?= $row['Name']; ?></td>
    <td><?= $row['Job_Title']; ?></td>
    <td><?= $row['Application_Status']; ?></td>
    <td><?= $row['Interview_Status']; ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>