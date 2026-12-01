<?php
//if($_SERVER["REQUEST_METHOD"] == "POST"){
//    echo"post";
//    var_dump($_POST);
//}else{
//    echo "get";
//    var_dump($_GET);
//}
//echo $_POST['test'];
if(!empty($_POST['test'])){
    if(is_numeric($_POST['test'])){
        echo "jest liczba";
        if($_POST['test'] >10){
            echo $_POST['test'];
        }
    }else{
        echo "nie jest liczba ale ma: ";
        echo strlen($_POST['test'])." znakow";
    }

}else{
    echo "test nic nie zawiera";
}