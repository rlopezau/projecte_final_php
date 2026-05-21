<?php include 'db.php'; include 'header.php'; ?>

<form method="POST">

Data: <input type="date" name="data"><br>


Local:
<select name="local">
<?php
$res = $conn->query("SELECT * FROM equips");
while($e = $res->fetch_assoc()){
    echo "<option value='{$e['id']}'>{$e['nom']}</option>";
}
?>
</select>

Visitant:
<select name="visit">
<?php
$res = $conn->query("SELECT * FROM equips");
while($e = $res->fetch_assoc()){
    echo "<option value='{$e['id']}'>{$e['nom']}</option>";
}
?>
</select>

<button type="submit">Crear</button>
</form>

<?php
if($_POST){

    if($_POST['local'] == $_POST['visit']){
        echo "ERROR: mateix equip!";
    } else {

        $stmt = $conn->prepare("INSERT INTO partits (data_partit,id_equip_local,id_equip_visit) VALUES (?,?,?)");
        $stmt->bind_param("sii",
            $_POST['data'],
            $_POST['local'],
            $_POST['visit']
        );
        $stmt->execute();

        echo "Partit creat!";
    }
}
?>

<?php include 'footer.php'; ?>

if ($_POST['id_local'] == $_POST['id_visit']) {
    echo "Error: un equip no pot jugar contra si mateix";
    exit;
}