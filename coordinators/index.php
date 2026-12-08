<!-- Coordinators index file
To write to the database, include the config file -->
<?php
require_once("../config/database.php");

//Same as the other index files, assume the coordinator's ID is a static number.
$coordinatorID = 1;

//Applicants query
$appQuery = "
SELECT
    s.Name,
    p.Job_Title,
    a.Application_Status,
    a.Interview_Status
FROM Applications a
JOIN Students s ON a.S_ID = s.S_ID
JOIN Positions p ON a.P_ID = p.P_ID
WHERE a.C_ID = $coordinatorID
";

$applications = $pdo->query($appQuery);

//Work terms query
$termQuery = "
SELECT
    s.Name,
    p.Job_Title,
    wt.Start_Date,
    wt.End_Date
FROM work_terms wt
JOIN students s
    ON wt.S_ID = s.S_ID
JOIN positions p
    ON wt.P_ID = p.P_ID
";

$terms = $pdo->query($termQuery);

$statsQuery = "
SELECT
    COUNT(*) AS TotalApplications
FROM Applications
WHERE C_ID = $coordinatorID
";

$stats = $pdo->query($statsQuery)->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Coordinator Dashboard</title>
</head>
<body>

<h1>Coordinator Dashboard</h1>

<h2>Applications Managed</h2>

<p>
    Total Applications:
    <?= $stats['TotalApplications']; ?>
</p>

<table border="1">
<tr>
    <th>Student</th>
    <th>Position</th>
    <th>Application Status</th>
    <th>Interview Status</th>
</tr>

<?php while($row = $applications->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td>
        <?= $row['Name']; ?>
    </td>
    <td><?= $row['Job_Title']; ?></td>
    <td><?= $row['Application_Status']; ?></td>
    <td><?= $row['Interview_Status']; ?></td>
</tr>
<?php endwhile; ?>

</table>

<h2>Work Terms</h2>

<table border="1">
<tr>
    <th>Student</th>
    <th>Position</th>
    <th>Start Date</th>
    <th>End Date</th>
</tr>

<?php while($row = $terms->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
    <td><?= $row['Name']; ?></td>
    <td><?= $row['Job_Title']; ?></td>
    <td><?= $row['Start_Date']; ?></td>
    <td><?= $row['End_Date']; ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>