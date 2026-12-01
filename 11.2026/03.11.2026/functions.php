<?php
//funkcja testowa jako pierwsza napisana
function hello($ile=1,$napis="Hello World!")
{
    for ($i=0;$i<$ile;$i++){
        echo $napis;
    }
    echo "<br />";

}
//funckja do obliczania pola kwadrat
function kwadrat($a){
    return ($a*$a);
}