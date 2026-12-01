<?php
if(!empty($_POST['test1'])&&!empty($_POST['test2'])){
    if(strlen($_POST['test1']) >3){
        echo $_POST['test1'];
    }else{
        echo"podaj conajmnije 3 znaki";
    }
}else{
    echo "podaj dane";
}
