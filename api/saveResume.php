<?php

session_start();
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];

$name = $data['name'];
$location = $data['location'];
$email = $data['email'];
$phone = $data['phone'];
$linkedin = $data['linkedin'];
$github = $data['github'];
$objective = $data['objective'];
$education = $data['education'];
$projects = $data['projects'];
$skills = $data['skills'];

$sql = "INSERT INTO resumes
(user_id,fullname,location,email,phone,linkedin,github,objective,education,projects,skills)
VALUES
('$user_id','$name','$location','$email','$phone','$linkedin','$github','$objective','$education','$projects','$skills')";

if(mysqli_query($conn,$sql))
{
    echo "success";
}
else
{
    echo "error";
}
?>