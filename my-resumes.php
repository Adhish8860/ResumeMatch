<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM resumes
        WHERE user_id='$user_id'
        ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Resumes</title>

    <style>

    body{
        font-family:Arial,sans-serif;
        padding:30px;
        background:#f4f6f9;
    }

    h2{
        margin-bottom:20px;
    }

    table{
        width:100%;
        background:white;
        border-collapse:collapse;
        box-shadow:0 0 10px rgba(0,0,0,0.1);
    }

    th,td{
        padding:12px;
        border:1px solid #ddd;
        text-align:center;
    }

    th{
        background:#2563eb;
        color:white;
    }

    .btn{
        padding:6px 12px;
        text-decoration:none;
        border-radius:4px;
        color:white;
        margin:2px;
        display:inline-block;
    }

    .view{
        background:#16a34a;
    }

    .edit{
        background:#f59e0b;
    }

    .delete{
        background:#dc2626;
    }

    .match{
        background:#2563eb;
    }

    </style>

</head>
<body>

<h2>My Resumes</h2>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Date</th>
    <th>Actions</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['fullname']; ?></td>

    <td><?php echo $row['created_at']; ?></td>

    <td>

        <a class="btn view"
           href="view-resume.php?id=<?php echo $row['id']; ?>">
            View
        </a>

        <a class="btn edit"
           href="edit-resume.php?id=<?php echo $row['id']; ?>">
            Edit
        </a>

        <a class="btn delete"
           href="delete-resume.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this resume?')">
            Delete
        </a>

        <a class="btn match"
           href="job-match.php?id=<?php echo $row['id']; ?>">
            Match Job
        </a>

    </td>

</tr>

<?php
}
?>

</table>

</body>
</html>