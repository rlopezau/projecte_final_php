<?php include 'db.php'; include 'header.php';

$id = $_GET['id'];

$sql = "SELECT p.*, e1.nom as local, e2.nom as visitant
FROM partits p
JOIN equips e1 ON p.id_equip_local=e1.id
JOIN equips e2 ON p.id_equip_visit=e2.id
WHERE p.id=$id";


$p = $conn->query($sql)->fetch_assoc();
?>

<h2>Detall partit</h2>

<p><?= $p['local'] ?> vs <?= $p['visitant'] ?></p>

<form method="POST">
Gols local: <input type="number" name="gl" value="<?= $p['gols_local'] ?>"><br>
Gols visitant: <input type="number" name="gv" value="<?= $p['gols_visitant'] ?>"><br>

Estat:
<select name="estat">
<option>programat</option>
<option>jugat</option>
<option>cancel·lat</option>
</select>

<button>Guardar</button>
</form>

<?php
if($_POST){
    $stmt = $conn->prepare("UPDATE partits SET gols_local=?, gols_visitant=?, estat=? WHERE id=?");
    $stmt->bind_param("iisi",
        $_POST['gl'],
        $_POST['gv'],
        $_POST['estat'],
        $id
    );
    $stmt->execute();

    echo "Actualitzat!";
}
?>

<?php include 'footer.php'; ?>