<?php include 'db.php'; include 'header.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM jugadors WHERE id=$id");
$j = $res->fetch_assoc();
?>


<form method="POST">
<input type="text" name="nom" value="<?= $j['nom'] ?>"><br>

<button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $conn->query("UPDATE jugadors SET nom='{$_POST['nom']}' WHERE id=$id");
    echo "Actualitzat!";
}
?>

<?php include 'footer.php'; ?>