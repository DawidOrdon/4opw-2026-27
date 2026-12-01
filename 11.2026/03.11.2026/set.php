<?php
session_start();
if(isset($_POST['info'])){
    $_SESSION['info'] = $_POST['info'];
}
header("Location:index.php");