<?php include 'db.php'; include 'header.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM equips WHERE id=$id");
$e = $res->fetch_assoc();
?>


<h2>Editar equip</h2>

<form method="POST">
Nom: <input type="text" name="nom" value="<?= $e['nom'] ?>"><br>
Ciutat: <input type="text" name="ciutat" value="<?= $e['ciutat'] ?>"><br>
Any: <input type="number" name="any" value="<?= $e['any_fundacio'] ?>"><br>
Colors: <input type="text" name="colors" value="<?= $e['colors'] ?>"><br>

<button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $stmt = $conn->prepare("UPDATE equips SET nom=?, ciutat=?, any_fundacio=?, colors=? WHERE id=?");
    $stmt->bind_param("ssisi",
        $_POST['nom'],
        $_POST['ciutat'],
        $_POST['any'],
        $_POST['colors'],
        $id
    );

    $stmt->execute();
    echo "Actualitzat!";
}
?>

<?php include 'footer.php'; ?>