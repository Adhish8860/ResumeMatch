<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="sidebar">

    <h2>ResumeMatch</h2>

    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>

        <li>
            <a href="create-resume.php">
                Create Resume
            </a>
        </li>

        <li>
            <a href="my-resumes.php">
                My Resumes
            </a>
        </li>

        <li><a href="my-resumes.php">Job Match</a></li>

        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>
    </ul>

</div>

<div class="main">

    <h1>
        Welcome, <?php echo $_SESSION['fullname']; ?>
    </h1>

    <div class="cards">

        <div class="card">
            <h3>Total Resumes</h3>
            <p>Saved Resumes</p>
        </div>

        <div class="card">
            <h3>Job Matches</h3>
            <p>ATS Score & Skill Match</p>
        </div>

        <div class="card">
            <h3>Templates</h3>
            <p>1 Active</p>
        </div>

    </div>

</div>

</body>
</html>