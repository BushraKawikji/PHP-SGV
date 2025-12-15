<?php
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
    <h2>Hello From Admin Page</h2>
    <form action="form.php" method="get">
        <input type="submit" value="Logout" name="logout">
    </form>
</body>

</html>
<?php
// echo $_SESSION["username"] . " " . $_SESSION["password"];
if (isset($_GET["logout"])) {
    session_destroy();
    header("location: form.php");
}
?>