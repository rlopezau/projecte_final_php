<?php include 'db.php';

$id = $_GET['id'];

// comprovar jugadors
$j = $conn->query("SELECT id FROM jugadors WHERE id_equip=$id");

// comprovar partits
$p = $conn->query("
    SELECT id FROM partits 
    WHERE id_equip_local=$id OR id_equip_visit=$id
");

if($j->num_rows > 0 || $p->num_rows > 0){
    echo "❌ No es pot eliminar: té jugadors o partits associats";
    exit;
}

// eliminar
$conn->query("DELETE FROM equips WHERE id=$id");

header("Location: equips.php");