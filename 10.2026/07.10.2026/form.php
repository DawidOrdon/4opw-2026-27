<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        button{
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            width: 50px;
            height: 50px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<form action="./script.php" method="post">
    <label for="test">testowa wartosc </label><input type="number" name="test" id="test">
    <input type="tel">
    <input type="submit" value="wyslij">

</form>
<form action="./script.php" method="get">
    <label for="cos"></label><input type="number" name="test" id="cos">
    <input type="submit" value="wyslij">
</form>

<a href="./script.php?zmienna=54"><button>klik</button></a>




<form action="" method="post">
    <input type="number" name="" id="">
    <input type="number" name="" id="">
    <button name="type" value="+">+</button>
    <button name="type" value="-">-</button>
    <button name="type" value="/">/</button>
    <button name="type" value="*">*</button>
</form>
</body>
</html>