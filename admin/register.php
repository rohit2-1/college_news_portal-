<?php
include("../config/db.php");

$message = "";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if username already exists
    $check = "SELECT * FROM admin 
              WHERE username='$username'";

    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){

        $message = "Username already exists";

    } else {

        $sql = "INSERT INTO admin(username, password)
                VALUES('$username', '$password')";

        if(mysqli_query($conn, $sql)){
            $message = "Admin Registered Successfully";
        }
        else{
            $message = "Registration Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register</title>

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="login-container">

    <div class="login-box">

        <h2>Register Admin</h2>
        <p class="subtitle">
            Create New Admin Account
        </p>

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

            <button type="submit" name="register">
                Register
            </button>

            <p class="error">
                <?php echo $message; ?>
            </p>

            <p style="text-align:center; margin-top:15px;">
                Already have an account?
               <bold><a href="login.php" style="color:#3498db; text-decoration:none;">Login</a></bold>
            </p>

        </form>

    </div>

</div>

</body>
</html>