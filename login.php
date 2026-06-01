<?php
session_start();
include("config/db.php");

$msg = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $msg = "Invalid Password";
        }
    }
    else
    {
        $msg = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Login</h2>

    <?php
    if($msg != "")
    {
        echo "<p style='color:red;text-align:center;'>$msg</p>";
    }
    ?>

    <form method="POST">

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <div class="link">
        <p>Don't have an account?</p>
        <a href="register.php">Register Here</a>
    </div>

</div>

</body>
</html>