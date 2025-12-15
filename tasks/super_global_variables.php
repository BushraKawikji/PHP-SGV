<?php
session_start();
?>
<?php
$fNum = $_GET['firstNum'] ?? '';
$sNum = $_GET['secondNum'] ?? '';
$op = $_GET['operation'] ?? '';
$result = '';
if (isset($_GET['operation'])) {

  if ($op === 'clear') {
    $fNum = $sNum = '';
    $result = '';
  } elseif (isset($_GET['firstNum']) && isset($_GET['secondNum'])) {
    $fNum = (float)$fNum;
    $sNum = (float)$sNum;

    switch ($op) {
      case 'add':
        $result = $fNum + $sNum;
        break;
      case 'sub':
        $result = $fNum - $sNum;
        break;
      case 'mul':
        $result = $fNum * $sNum;
        break;
      case 'div':
        $result = ($sNum == 0) ? "Cannot divide by 0" : ($fNum / $sNum);
        break;
    }
  } else {
    echo "Please enter the numbers.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <h2>Request Method</h2>
  <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" name="login" value="Login">
  </form>

  <?php
  if (isset($_POST['login'])) {
    echo "The data sent by: " . $_SERVER['REQUEST_METHOD'];
  }
  ?>

  <hr>
  <h2>Mini Search</h2>
  <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
    <input type="text" name="text">
    <input type="submit" name="searchBtn" value="Search">
  </form>
  <?php
  if (isset($_REQUEST['searchBtn']) && !empty($_REQUEST['text'])) {
    $domain = $_REQUEST['text'];
    $url = "https://www." . $domain . ".com";
    header("location: $url");
  }
  ?>

  <hr>
  <h2>Calculator</h2>
  <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
    First Number:<input type="number" name="firstNum" value="<?= $fNum ?>"><br>
    Second Num:<input type="number" name="secondNum" value="<?= $sNum ?>"><br>
    Result:<input type="text" value="<?= $result ?>" disabled><br>

    <button type="submit" name="operation" value="add">+</button>
    <button type="submit" name="operation" value="sub">-</button>
    <button type="submit" name="operation" value="mul">*</button>
    <button type="submit" name="operation" value="div">/</button>
    <button type="submit" name="operation" value="clear">Clear</button>
  </form>

  <hr>
  <h2>To Do List</h2>
  <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
    <input type="text" placeholder="Enter your tasks..." name="task">
    <input type="submit" name="addTask" value="Add Task" style="background-color: yellow; border:none; padding: 5px;">
  </form>
  <?php
  if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
  }

  if (isset($_GET['addTask'])) {
    $_SESSION['tasks'][] = ['text' => $_SESSION['tasks'], 'done' => false];
  } else {
    echo "Enter a task to add";
  }

  if (isset($_GET['done'])) {
    $i = (int)$_GET['done'];
    if (isset($_SESSION['tasks'][$i])) {
      $_SESSION['tasks'][$i]['done'] = true;
    }
  }

  if (isset($_GET['delete'])) {
    $i = (int)$_GET['delete'];
    if (isset($_SESSION['tasks'][$i])) {
      unset($_SESSION['tasks'][$i]);
      $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    }
  }


  $dom = new DOMDocument();

  foreach ($_SESSION['tasks'] as $i => $task) {

    $div = $dom->createElement('div');
    $div->setAttribute('style', 'display:flex; justify-content:space-between; width:320px; margin:6px 0; align-items:center;');

    $span = $dom->createElement('span', $task['text']);
    if ($task['done']) {
      $span->setAttribute('style', 'text-decoration:line-through; color:gray;');
    }

    $btnBox = $dom->createElement('div');
    $btnBox->setAttribute('style', 'display:flex; gap:8px;');

    $doneForm = $dom->createElement('form');
    $doneForm->setAttribute('method', 'get');
    $doneBtn = $dom->createElement('button', 'Done');
    $doneBtn->setAttribute('name', 'done');
    $doneBtn->setAttribute('value', (string)$i);
    $doneBtn->setAttribute('style', 'background:green; color:white; border:none; padding:4px 10px; cursor:pointer;');

    if ($task['done']) {
      $doneBtn->setAttribute('disabled', 'true');
      $doneBtn->setAttribute('style', 'background:#aaa; color:white; border:none; padding:4px 10px;');
    }

    $doneForm->appendChild($doneBtn);

    $delForm = $dom->createElement('form');
    $delForm->setAttribute('method', 'get');
    $delBtn = $dom->createElement('button', 'Delete');
    $delBtn->setAttribute('name', 'delete');
    $delBtn->setAttribute('value', (string)$i);
    $delBtn->setAttribute('style', 'background:red; color:white; border:none; padding:4px 10px; cursor:pointer;');

    $delForm->appendChild($delBtn);

    $btnBox->appendChild($doneForm);
    $btnBox->appendChild($delForm);

    $div->appendChild($span);
    $div->appendChild($btnBox);

    $dom->appendChild($div);
  }

  echo $dom->saveHTML();
  ?>
  <hr>
  <h2>5)</h2>
  <?php
  echo "Script name is: " . $_SERVER['SCRIPT_NAME'];
  ?>
  <hr>
  <h2>6)</h2>
  <?php
  echo "Request Time is: " . date('h:i:s', $_SERVER['REQUEST_TIME']);
  ?>
  <h2>7)</h2>
  <?php

  if (!isset($_SESSION['refresh_count'])) {
    $_SESSION['refresh_count'] = 1;
  } else {
    $_SESSION['refresh_count']++;
  }

  echo "Page refreshed: " . $_SESSION['refresh_count'] . " times";
  echo "<hr><h2>8)</h2>";
  setcookie("name", "Bushra", time() + 86400, "/", "", false, true);
  print_r($_COOKIE["name"]);
  setcookie("name", "Bushra", time() - 0);
  ?>
</body>

</html>