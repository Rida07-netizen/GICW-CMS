<?php
include "config.php";
session_start();

if(isset($_SESSION['username'])){
    header("Location: {$hostname}/admin/dashboard.php");
    exit;
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <h3 class="text-center">Admin Login</h3>

            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <input type="submit" name="login" class="btn btn-primary btn-block" value="Login">

            </form>

            <?php
            if(isset($_POST['login'])){
                $username = mysqli_real_escape_string($conn, $_POST['username']);
                $password = md5($_POST['password']);

                $sql = "SELECT user_id, username, role FROM user 
                        WHERE username='$username' AND password='$password'";

                $result = mysqli_query($conn, $sql);

                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_assoc($result);

                    $_SESSION['username']  = $row['username'];
                    $_SESSION['user_id']   = $row['user_id'];
                    $_SESSION['user_role'] = $row['role'];

                    header("Location: {$hostname}/admin/dashboard.php");
                    exit;
                } else {
                    echo "<div class='alert alert-danger'>Invalid Username or Password</div>";
                }
            }
            ?>

        </div>
    </div>
</div>
</body>
</html>
