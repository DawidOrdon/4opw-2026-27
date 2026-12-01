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
    <input type="number" name="start" id="">
    <input type="number" name="koniec" id="">
    <input type="number" name="krok" id="">
    <input type="submit" value="wyslij" name="zad1">
</form>

<?php
//Zadanie 1 – Formularz i pętla for — 5 pkt
//Utwórz formularz, w którym użytkownik podaje:
//liczbę początkową,
//liczbę końcową,
//krok.
//Po wysłaniu formularza:
//Sprawdź, czy wszystkie wartości zostały podane. 1 pkt
//Sprawdź, czy wszystkie wartości są liczbami całkowitymi. 1 pkt
//Sprawdź, czy liczba początkowa jest mniejsza od końcowej oraz czy krok jest większy od 0. 1 pkt
//Za pomocą pętli for wypisz liczby od wartości początkowej do końcowej z podanym krokiem. 1 pkt
//Policz i wyświetl sumę wygenerowanych liczb. 1 pkt
if(isset($_POST["zad1"])){
    if(!empty($_POST["start"])&&!empty($_POST["koniec"])&&!empty($_POST["krok"])){
//        if(is_int($_POST["start"])&&is_int($_POST["koniec"])&&is_int($_POST["krok"])){
            if($_POST["start"]<$_POST["koniec"]&&$_POST['krok']>0){
                $suma=0;
                for($i=$_POST["start"];$i<=$_POST["koniec"];$i+=$_POST["krok"]){
                    echo $i."<br />";
                    $suma+=$i;
                }
                echo "suma ".$suma;
            }
//        }
    }
}

$arr = ['klucz1'=>"wartosc 1","klucz2"=>"wartosc 2"];
foreach ($arr as $key => $value) {
    echo $key." ".$value."<br />";
}
?>
</body>
</html>