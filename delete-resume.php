<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM resumes
        WHERE id='$id'
        AND user_id='$user_id'";

mysqli_query($conn,$sql);

header("Location: my-resumes.php");
exit();

?>