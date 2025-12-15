<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    echo "<h2>1)</h2>";
    // echo phpversion() . " " . phpinfo();

    echo "<hr><h2>2)</h2>";
    $string1 = "Tomorrow I'll learn PHP global variables.";
    $string2 = 'This is a bad command: del c:\*. *';
    echo $string1 . " " . $string2;
    ?>
    <hr>
    <h2>3)</h2>
    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
        <input type="text" name="name" placeholder="Enter Your name..."><input type="submit" name="display">
    </form>
    <?php
    if (isset($_GET['display'])) {
        echo "Your name is " . $_GET['name'];
    }
    ?>
    <?php

    echo "<hr><h2>4)</h2>";
    echo "IP address: " . $_SERVER['REMOTE_ADDR'];
    echo "<hr><h2>5)</h2>";
    echo $_SERVER['PHP_SELF'];
    echo "<hr><h2>6)</h2>";
    $url = "https://www.w3schools.com/php/default.asp";
    $strUrl = parse_url($url);
    echo "scheme: " . $strUrl['scheme'] . " , Host: " . $strUrl['host'] . " , path: " . $strUrl['path'];
    // print_r($strUrl);
    echo "<hr><h2>7)</h2>";
    $txt = "PHP Tutorial";
    $txt = explode(" ", $txt);
    foreach ($txt as $t) {
        $firstChar = substr($t, 0, 1);
        $word = substr($t, 1);
        echo "<span style='color: red;'>$firstChar</span>$word ";
    }
    ?>
    <hr>
    <h2>8)</h2>
    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
        <button type="submit" name="redirect">Click here</button>
    </form>
    <?php
    if (isset($_GET['redirect'])) {
        header("location: https://www.w3schools.com");
    }
    foreach ($_SERVER as $key => $val) {
        echo "[" . $key . "]" . " " . $val . "<br>";
    }
    ?>
</body>

</html>