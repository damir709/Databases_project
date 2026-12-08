<!-- Main dashboard index page -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title>College Co-op Management System</title>
    <!--Styling of this page was also used in the CP3490 course project-->
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: auto;
            text-align: center;
            padding-top: 50px;
        }

        .portal-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }

        .portal {
            border: 1px solid #ccc;
            padding: 20px;
            width: 200px;
            border-radius: 8px;
        }

        .portal a {
            text-decoration: none;
            display: block;
            margin-top: 10px;
            padding: 10px;
            background: #B88D11;
            color: white;
            border-radius: 4px;
        }

        .portal a:hover {
            background: #856508;
        }
    </style>
</head>
<body>
    <!--Students, employers, and coordinators each have their own page -->
    <h1>College Co-op Management System</h1>

    <p>
        Welcome to the Co-op Work Placement Portal.
    </p>

    <div class="portal-container">

        <div class="portal">
            <h2>Students</h2>

            <a href="students/index.php">
                Student Dashboard
            </a>
        </div>

        <div class="portal">
            <h2>Employers</h2>

            <a href="employers/index.php">
                Employer Dashboard
            </a>
        </div>

        <div class="portal">
            <h2>Co-op Coordinators</h2>

            <a href="coordinators/index.php">
                Coordinator Dashboard
            </a>
        </div>

    </div>

</body>
</html>