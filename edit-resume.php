<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM resumes WHERE id='$id'";
$result = mysqli_query($conn,$sql);

$resume = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $fullname = $_POST['fullname'];
    $location = $_POST['location'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $linkedin = $_POST['linkedin'];
    $github = $_POST['github'];
    $objective = $_POST['objective'];
    $education = $_POST['education'];
    $projects = $_POST['projects'];
    $skills = $_POST['skills'];

    $update = "UPDATE resumes SET

    fullname='$fullname',
    location='$location',
    email='$email',
    phone='$phone',
    linkedin='$linkedin',
    github='$github',
    objective='$objective',
    education='$education',
    projects='$projects',
    skills='$skills'

    WHERE id='$id'";

    mysqli_query($conn,$update);

    header("Location: my-resumes.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Resume</title>
    <link rel="stylesheet" href="css/resume.css">
</head>
<body>

<div class="form-section">

<h2>Edit Resume</h2>

<form method="POST">

<input type="text"
name="fullname"
value="<?php echo $resume['fullname']; ?>">

<input type="text"
name="location"
value="<?php echo $resume['location']; ?>">

<input type="email"
name="email"
value="<?php echo $resume['email']; ?>">

<input type="text"
name="phone"
value="<?php echo $resume['phone']; ?>">

<input type="text"
name="linkedin"
value="<?php echo $resume['linkedin']; ?>">

<input type="text"
name="github"
value="<?php echo $resume['github']; ?>">

<textarea name="objective"><?php echo $resume['objective']; ?></textarea>

<textarea name="education"><?php echo $resume['education']; ?></textarea>

<textarea name="projects"><?php echo $resume['projects']; ?></textarea>

<textarea name="skills"><?php echo $resume['skills']; ?></textarea>

<button type="submit" name="update">
    Update Resume
</button>

</form>

</div>

</body>
</html>