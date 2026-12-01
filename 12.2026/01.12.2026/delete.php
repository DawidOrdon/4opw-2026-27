<?php
$db = new mysqli("localhost", "root", "", "samochody");
if(!empty($_GET['id'])){
    $sql = "DELETE FROM pojazdy WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    header("Location: index.php");
}
header("Location: index.php");