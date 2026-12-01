<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolore ea fugiat harum mollitia optio perspiciatis suscipit
    ut veritatis. A ad amet asperiores consequatur explicabo, in ipsam obcaecati quam qui saepe.</p>
<?php
echo "witajcie";
if (1 == 1) {
    ?><p>cos true</p><?php
} else {
    ?><p>cos false</p><?php
}

$zmienna1 = "test";
$zmienna2 = 54;
$zmienna3 = True;
$zmienna4 = 6.243;
$zmienna5 = "test $zmienna2" . $zmienna1;
var_dump($zmienna1);
echo(gettype($zmienna2));
echo "<br /><br /><br /><br />";
if (is_float($zmienna4)) {
    echo("zmienna typu float");
} else {
    echo("zmienna innego typu");
}
echo "<br /><br /><br /><br />";
echo $zmienna5;
echo "<br /><br /><br /><br />";
echo strlen($zmienna5);
echo "<br /><br /><br /><br />";
$zmienna = <<<etyk
        jsdassnkldasf
        sgdf
        sfgg
        df
        fgd
        fgsfgd
        fgd
        sfgd
        
etyk;
$arr = [
        1, 2, 3, 4,
        [
            41,
            [
                421,423,"tost"
            ],
            43, 44
        ],
        6, 7, 8, 9
    ];
echo "<br /><br /><br /><br />";
echo $arr[4][1][2];
echo "<br /><br /><br /><br />";
$auta=[
        "psz4323"=>["marka"=>"opel","model"=>"astra"],
        "po4232"=>["marka"=>"volvo","model"=>"xc70"],
        "pz43123"=>["marka"=>"alfa","model"=>"na lawecie"],
];
echo $auta["pz43123"]["marka"];
echo "<br /><br /><br /><br />";
$arr2=[2,3,43,56,56=>23];
var_dump($arr2);
echo "<br />";
unset($arr2[2]);
var_dump($arr2);
$arr2[]=43;
echo "<br />";
var_dump($arr2);
echo "<br /><br /><br /><br />";
?>
<p>costam</p>
</body>
</html>