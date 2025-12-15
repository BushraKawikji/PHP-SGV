<!-- <?php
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
        <input type="submit" value="Login" name="login">
    </form>
</body>

</html>

<?php
$_SESSION['role'] = "admin";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["username"]) && !empty($_POST["password"])) {
        $password = $_POST["password"];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $_SESSION["username"] = $_POST["username"];
        $_SESSION["password"] = $hash;
        if ($_SESSION['role'] == "admin") {
            header("location: admin.php");
        } else {
            header("location: home.php");
        }
    } else {
        echo "Missing username/password";
    }
}
// foreach ($_SERVER as $k => $v) {
//     echo "$k = $v <br>";
// }

// password_verify();
?> -->