<?php
include_once("./functions.php");
//!!!!!!!!!!!!!!!
session_start();
//!!!!!!!!!!!!!!!
include_once("./header.php");
?>

<form action="./set.php" method="post">
    <label for="info">info</label><input type="text" name="info" id="info">
    <input type="submit">
</form>
<a href="./destroy.php">zniszcz</a>
<?php
    if(isset($_SESSION['info'])){
        echo $_SESSION['info'];
    }else{
        echo "nie ma sesji";
    }

//    hello($_POST['ile'],$_POST['napis']);
//    hello(4,"Witaj świecie!");


    $pole_kw = kwadrat(65);
    echo $pole_kw;
    echo "<br /><br />";
    echo kwadrat(5)
?>
</body>
</html>