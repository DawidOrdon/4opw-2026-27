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
<select name="" id="">
    <?php
        $arr=['el1','el2','el3','el4','el5','el6','el7','el8','el9','el10'];
        foreach ($arr as $item) {
            echo"<option value='$item'>$item</option>";
        }
    ?>
</select>
</body>
</html>