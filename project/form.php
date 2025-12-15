<?php

use function PHPSTORM_META\elementType;

session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="<?php $_SERVER["PHP_SELF"] ?>" method="post">
        <label for="">Username:</label><br>
        <input type="text" name="username"><br>
        <label for="">Password:</label><br>
        <input type="password" name="password"><br>
        <input type="radio" name="role" value="admin">Admin
        <input type="radio" name="role" value="user">User<br>
        <input type="submit" value="Login" name="login">
    </form>
</body>

</html>
<?php
if (isset($_POST['login'])) {
    if (!empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['role'])) {
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['password'] = $_POST['password'];
        $_SESSION['role'] = $_POST['role'];
        if ($_SESSION['role'] == "admin") {
            header("location: admin.php");
        } else {
            header("location: user.php");
        }
    } else {
        echo "Fill all the fields";
    }
}
?>