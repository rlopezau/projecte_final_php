<?php include 'db.php'; include 'header.php'; ?>

<h2>Nou jugador</h2>

<form method="POST">
Nom: <input type="text" name="nom"><br>
Posició: <input type="text" name="posicio"><br>
Dorsal: <input type="number" name="dorsal"><br>
Data naixement: <input type="date" name="data_naix"><br>


Equip:
<select name="id_equip">
<?php
$res = $conn->query("SELECT * FROM equips");
while($e = $res->fetch_assoc()){
    echo "<option value='{$e['id']}'>{$e['nom']}</option>";
}
?>
</select><br>

<button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $stmt = $conn->prepare("INSERT INTO jugadors (nom,posicio,dorsal,data_naix,id_equip) VALUES (?,?,?,?,?)");
    $stmt->bind_param("ssisi",
        $_POST['nom'],
        $_POST['posicio'],
        $_POST['dorsal'],
        $_POST['data_naix'],
        $_POST['id_equip']
    );
    $stmt->execute();

    echo "Jugador afegit!";
}
?>

<?php include 'footer.php'; ?>