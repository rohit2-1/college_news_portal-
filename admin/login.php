<!-- admin/login.php -->

<?php
session_start();
include("../config/db.php");

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin 
            WHERE username='$username' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
    }
    else{
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="login-container">

    <div class="login-box">
<a href="../index.php" aria-label="Close" style="float:right;
 text-decoration:none;
  color: #ff4d4d;
   font-size: 35px;
    font-weight: bold;
  

    ">&times;</a>
        <h2>College News Portal</h2>
        <p class="subtitle">Admin Login Panel</p>

        <form method="POST">

            <div class="input-group">
                <label>Username</label>
                <input type="text" 
                       name="username" 
                       placeholder="Enter Username"
                       required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" 
                       name="password" 
                       placeholder="Enter Password"
                       required>
            </div>

            <button type="submit" name="login">
                Login
            </button>
            <p style="text-align:center; margin-top:15px;">
    Don't have an account?<bold><a href="register.php" style="color:#3498db; text-decoration:none;"> Register as Admin</a></bold>
    
</p>

            <p class="error">
                <?php echo $error; ?>
            </p>

        </form>

    </div>

</div>

</body>
</html>