<!-- Config file for the database, including a root username and password -->
<!-- If missing, this program will throw errors and deny access to the database. -->
<?php

//Name of the database in phpMyadmin is collegeDB, username is root, password is empty
$host = "localhost";
$dbname = "collegeDB";
$username = "root";
$password = "";

// Try to connect to the database using these credentials
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
}
// Catch any errors that are thrown and display them
catch(PDOException $e)
{
    die("Connection failed: " . $e->getMessage());
}