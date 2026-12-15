<?php
    $db = new mysqli("localhost", "root", "", "samochody");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        #dane td, #dane tr, #dane, #dane th{
            border-collapse: collapse;
            border: 1px solid black;
            padding: 3px;
        }
    </style>
</head>
<body>
<form action="" method="post" style="display: block; float: left">
    <table>
        <tr>
            <td><label for="marka">marka</label></td>
            <td><input type="text" name="marka" id="marka"></td>
        </tr>
        <tr>
            <td><label for="model">model</label></td>
            <td><input type="text" name="model" id="model"></td>
        </tr>
        <tr>
            <td><label for="cena">cena</label></td>
            <td><input type="number" name="cena" id="cena" step="0.01"></td>
        </tr>
        <tr>
            <td><label for="kolor">kolor</label></td>
            <td>
                <select name="kolor" id="kolor" style="width: 100%">
                    <?php
                        $sql = "select * from kolory";
                        $stmt=$db->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($row = $result->fetch_object()) {
                            echo "<option value=" . $row->id . ">" . $row->nazwa . "</option>";
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" value="zapisz" style="width: 100%;"></td>
        </tr>

    </table>
</form>
<div style="float:left;">
    <pre>
    <?php
        if(!empty($_GET['id'])){
            $sql = "SELECT pojazdy.id as id, marka, model, cena, nazwa FROM pojazdy join kolory on pojazdy.kolor = kolory.id where pojazdy.id = ?";
            $stmt = $db->prepare($sql);
            $stmt->bind_param("i", $_GET['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            var_dump($result->fetch_all());
        }
    ?>
        </pre>
</div>
<?php
if(!empty($_POST['marka']) && !empty($_POST['model']) && !empty($_POST['cena']) && !empty($_POST['kolor'])) {
    $sql = "INSERT INTO samochody.pojazdy (marka, model, cena, kolor) VALUES (?, ?, ?, ?);";
    $stmt = $db->prepare($sql);
    $stmt->bind_param('ssdi', $_POST['marka'], $_POST['model'], $_POST['cena'], $_POST['kolor']);
    $stmt->execute();
}
?>
<table id="dane" style="display: block;float: left; clear: both">
    <tr>
        <th>marka</th>
        <th>model</th>
        <th>cena</th>
        <th>kolor</th>
    </tr>
    <?php
        $sql="SELECT pojazdy.id as id, marka, model, cena, nazwa FROM pojazdy join kolory on pojazdy.kolor = kolory.id";
        $stmt=$db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_object()) {
            echo "<tr>";
            echo "<td>" . $row->marka . "</td>";
            echo "<td>" . $row->model . "</td>";
            echo "<td>" . $row->cena . "</td>";
            echo "<td>" . $row->nazwa . "</td>";
            echo "<td><a href='./delete.php?id={$row->id}'><button>usun</button></a></td>";
            echo "<td><a href='./update.php?id={$row->id}'><button>show</button></a></td>";
            echo "</tr>";
        }
    ?>
</table>
</body>
</html>