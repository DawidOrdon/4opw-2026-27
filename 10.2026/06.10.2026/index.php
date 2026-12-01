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
<form action="" method="post">
    <input type="number" name="min" id="">
    <input type="number" name="max" id="">
    <input type="number" name="krok" id="">
    <input type="submit" value="wyslij" name="zad1">
</form>
    <?php
    if(isset($_POST["zad1"])){
        if(!empty($_POST["min"]) && !empty($_POST["max"])&&!empty($_POST["krok"])){
            if(is_int($_POST["min"]) && is_int($_POST["max"])&&is_int($_POST["krok"])){
                if($_POST["min"] < $_POST["max"]&&$_POST['krok']>0){
                    $suma=0;
                    for($i=$_POST["min"];$i<=$_POST["max"];$i+=$_POST["krok"]){
                        echo"$i <br />";
                        $suma+=$i;
                    }
                    echo $suma;
                }else{
                    echo "dane";
                }
            }else{
                echo"nie int";
            }
        }else{
            echo"puste";
        }
    }
    ?>

<?php
$wyniki = [
    "Adam" => 72,
    "Ola" => 48,
    "Kamil" => 91,
    "Julia" => 67,
    "Marek" => 35
];
$suma=0;
$ilosc = 0;
$max_imie="";
$max=0;
$zaliczyli=0;
foreach ($wyniki as $key => $value) {
    echo $key.": ".$value;
    if($value>50){
        echo " zaliczone ";
        $zaliczyli++;
    }else{
        echo " niezaliczone ";
    }
    echo "<br />";
    $ilosc ++;
    $suma += $value;
    if($max<$value){
        $max=$value;
        $max_imie=$key;
    }
}
echo "średnia ".$suma/$ilosc." zaliczyli ".$zaliczyli." max wynik ".$max_imie." ".$max;
?>
<form action="" method="post">
    <input type="number" name="cena" id="">
    <input type="number" name="ilosc" id="">
    <input type="number" name="rabat" id="">
    <input type="submit" value="wyslij" name="zad3">
</form>
<?php
    if(isset($_POST["zad3"])){
        if(!empty($_POST["cena"]) && !empty($_POST["ilosc"]) && !empty($_POST["rabat"])){
            if($_POST['cena']>0 && is_int($_POST["ilosc"])&& $_POST['ilosc']>=1&&$_POST['ilosc']<=10){

            }
        }
    }
?>
</body>
</html>