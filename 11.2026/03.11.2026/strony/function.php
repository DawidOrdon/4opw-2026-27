<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        a{
            display: block;
            border: 1px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
<a href="page1.php" style="<?php echo $page == 1 ? 'background-color:gray;':""?>">page1</a>
<a href="page2.php" style="<?php echo $page == 2 ? 'background-color:gray;':""?>">page2</a>
<a href="page3.php" style="<?php echo $page == 3 ? 'background-color:gray;':""?>">page3</a>
</body>
</html>