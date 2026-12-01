<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PHP-if</title>
</head>
<body>
    <?php
        const stala=43;
        $zm=5;
        $zm+=4;
        $zm = $zm+4;

        $i=643;
        if($i==4){
            echo "4";
        }else if($i==5){
            echo "5";
        }else if($i==6){
            echo "6";
        }else{
            echo "inna";
        }

        switch ($i){
            case 1:{
                echo "1";
                break;
            }
            case 2:{
                echo "2";
                break;
            }
            case 3:{
                echo "3";
                break;
            }
            case 4:{
                echo "4";
                break;
            }
            default:{
                echo "inna";
                break;
            }
        }


        echo "<br />";

        if($i==="4"){
            echo $i;
        }else{
            echo "cos";
        }

    ?>
    <form action="./script.php" method="post">
        <input type="text" name="test1" id="">
        <input type="text" name="test2" id="">
        <input type="submit" value="post">
    </form>
    <form action="./script.php" method="get">
        <input type="text" name="test1" id="">
        <input type="submit" value="get">
    </form>
</body>
</html>