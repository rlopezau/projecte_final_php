<?php include 'db.php'; include 'header.php'; ?>

<h2>Partits</h2>
<a href="nou_partit.php">Nou partit</a>

<table>
<tr>
<th>Data</th>
<th>Local</th>
<th>Visitant</th>
<th>Resultat</th>
<th>Estat</th>
<th>Accions</th>
</tr>


<?php
$sql = "SELECT p.*, 
e1.nom as local, 
e2.nom as visitant
FROM partits p
JOIN equips e1 ON p.id_equip_local = e1.id
JOIN equips e2 ON p.id_equip_visit = e2.id";

$res = $conn->query($sql);

while($p = $res->fetch_assoc()){
    $resultat = ($p['estat']=='jugat') ? 
        "{$p['gols_local']} - {$p['gols_visitant']}" : "-";

    echo "<tr>
    <td>{$p['data_partit']}</td>
    <td>{$p['local']}</td>
    <td>{$p['visitant']}</td>
    <td>$resultat</td>
    <td>{$p['estat']}</td>
    <td>
        <a href='detall_partit.php?id={$p['id']}'>Detall</a>
        <a href='borrar_partit.php?id={$p['id']}'>Eliminar</a>
    </td>
    </tr>";
}
?>
</table>

<?php include 'footer.php'; ?>