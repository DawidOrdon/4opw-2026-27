<?php
if (!isset($_COOKIE['ile'])) {
    setcookie("ile", 1, time() + 3600);
}
if (isset($_COOKIE['points'])) {
    $points = $_COOKIE['points'];
} else {
    $points = 0;
}
if (isset($_POST['click'])) {
    $points += $_COOKIE['ile'];
    setcookie("points", $points, time() + 3600);
}
if (isset($_GET['ile'])) {
    $ile = $_COOKIE['ile'] + $_GET['ile'];
    setcookie("ile", $ile, time() + 3600);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form action="./index.php" method="post" id="form">
    <input type="hidden" name="click" value="true">
    <img src="./CO-TO-JEST-GRAFIKA-WEKTOROWA.jpg" alt="" onclick="document.getElementById('form').submit()">
</form>
<a href="./index.php?price=25&&ile=1">
    <button>+1 25</button>
</a>
<?php
echo $points;
?>
</body>
</html>