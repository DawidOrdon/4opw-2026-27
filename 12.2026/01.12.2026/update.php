<?php
if(!empty($_GET['id'])){
//    echo $_GET['id'];
    $db= new mysqli("localhost","root","","samochody");
    $sql="SELECT * FROM pojazdy where id = ?";
    $stmt=$db->prepare($sql);
    $stmt->bind_param("i",$_GET['id']);
    $stmt->execute();
    $result = $stmt->get_result();
//    podgląd czy zapytanie działa
//    echo"<pre>";
//    var_dump($result->fetch_all());
//    echo "</pre>";
    $row=$result->fetch_object();

}else{
    header("Location: index.php");
}?>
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
<table>
    <tr>
        <td><label for="marka">marka</label></td>
        <td><input type="text" name="marka" id="marka" value="<?php echo $row->marka;?>"></td>
    </tr>
    <tr>
        <td><label for="model">model</label></td>
        <td><input type="text" name="model" id="model" value="<?php echo $row->model;?>"></td>
    </tr>
    <tr>
        <td><label for="cena">cena</label></td>
        <td><input type="number" name="cena" id="cena" step="0.01" value="<?php echo $row->cena;?>"></td>
    </tr>
    <tr>
        <td><label for="kolor">kolor</label></td>
        <td>
            <select name="kolor" id="kolor" style="width: 100%">
                <?php
                $sql_kolory = "select * from kolory";
                $stmt_kolory=$db->prepare($sql_kolory);
                $stmt_kolory->execute();
                $result_kolory = $stmt_kolory->get_result();

                while ($row_kolory = $result_kolory->fetch_object()) {
                    $selected = "";
                    if($row_kolory->id==$row->kolor){
                        $selected = "selected";
                    }
                    echo "<option value=" . $row_kolory->id . " $selected>" . $row_kolory->nazwa . "</option>";
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td colspan="2"><input type="submit" value="zapisz" style="width: 100%;"></td>
    </tr>

</table>
</body>
</html>
