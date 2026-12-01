<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        div{
            border-radius: 3px;
            background-color: #ddd;
            width: 5vw;
            height: 5vw;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
<?php
    $zmienna = 1;
//    $zmienna = $zmienna +1;
//    $zmienna += 1;
//    $zmienna ++;
//    $zmienna --;
    echo $zmienna."<br />";
    echo "pre ".++$zmienna."<br />";
    echo "post ".$zmienna++."<br />";
    echo "final ".$zmienna."<br />";
    $zmienna++;

//    $i=0;
//    while ($i<10){
//        echo $i."<br />";
//        $i++;
//    }
//
//    do{
//        echo $i."<br />";
//        $i--;
//    }while($i>0);

//    $i=0;
//    while($i<100){
//        if($i%2==0){
//            echo $i."<br />";
//        }
//        $i++;
//    }
    for($i=0; $i<10;$i++){
        echo "<div>".$i."</div><br />";
    }

$h=20;
$w=20;
echo"<table>";
for($i=1;$i<=$h;$i++){
    echo"<tr>";
    for($z=1;$z<=$w;$z++){
        echo"<td>".$i*$z."</td>";
    }
    echo"</tr>";
}
echo"</table>";
$arr = ["frytki"=>1,"z"=>4,"bobra"=>32,53,4,4213,4,234,43];
foreach($arr as $key=>$zmienna){
    echo $zmienna." o kluczu ".$key."<br />";
}
?>
</body>
</html>