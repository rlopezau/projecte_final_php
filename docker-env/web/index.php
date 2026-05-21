<?php
include 'db.php';
include 'header.php';
?>

<h2>🏠 Inici - Resum del Torneig</h2>

<?php
// TOTAL EQUIPS
$equips = $conn->query("SELECT COUNT(*) as total FROM equips")->fetch_assoc()['total'];


// TOTAL JUGADORS
$jugadors = $conn->query("SELECT COUNT(*) as total FROM jugadors")->fetch_assoc()['total'];

// PARTITS JUGATS
$jugats = $conn->query("SELECT COUNT(*) as total FROM partits WHERE estat='jugat'")->fetch_assoc()['total'];

// PARTITS PROGRAMATS
$programats = $conn->query("SELECT COUNT(*) as total FROM partits WHERE estat='programat'")->fetch_assoc()['total'];
?>

<div style="display:flex; gap:20px; flex-wrap:wrap;">

    <div style="background:#3b82f6;color:white;padding:20px;border-radius:10px;width:200px;">
        <h3>Equips</h3>
        <p style="font-size:30px;"><?php echo $equips; ?></p>
    </div>

    <div style="background:#22c55e;color:white;padding:20px;border-radius:10px;width:200px;">
        <h3>Jugadors</h3>
        <p style="font-size:30px;"><?php echo $jugadors; ?></p>
    </div>

    <div style="background:#f59e0b;color:white;padding:20px;border-radius:10px;width:200px;">
        <h3>Partits Jugats</h3>
        <p style="font-size:30px;"><?php echo $jugats; ?></p>
    </div>

    <div style="background:#ef4444;color:white;padding:20px;border-radius:10px;width:200px;">
        <h3>Partits Programats</h3>
        <p style="font-size:30px;"><?php echo $programats; ?></p>
    </div>

</div>

<hr>

<h2>🏆 Top 3 Classificació</h2>

<?php
$sql = "
SELECT 
    e.nom,
    SUM(
        CASE 
            WHEN (p.id_equip_local = e.id AND p.gols_local > p.gols_visitant)
              OR (p.id_equip_visit = e.id AND p.gols_visitant > p.gols_local)
            THEN 3
            WHEN p.gols_local = p.gols_visitant THEN 1
            ELSE 0
        END
    ) AS punts
FROM equips e
LEFT JOIN partits p 
    ON (p.id_equip_local = e.id OR p.id_equip_visit = e.id)
    AND p.estat = 'jugat'
GROUP BY e.id
ORDER BY punts DESC
LIMIT 3
";

$result = $conn->query($sql);
?>

<table>
    <tr>
        <th>Posició</th>
        <th>Equip</th>
        <th>Punts</th>
    </tr>

<?php 
$pos = 1;
while($row = $result->fetch_assoc()):
?>
<tr>
    <td>
        <?php 
        if($pos == 1) echo "🥇";
        elseif($pos == 2) echo "🥈";
        elseif($pos == 3) echo "🥉";
        ?>
    </td>
    <td><?php echo $row['nom']; ?></td>
    <td><?php echo $row['punts'] ?? 0; ?></td>
</tr>
<?php 
$pos++;
endwhile; 
?>

</table>

<hr>

<h2>⚽ Últims Partits</h2>

<?php
$sql = "
SELECT 
    p.data_partit,
    e1.nom AS local,
    e2.nom AS visitant,
    p.gols_local,
    p.gols_visitant,
    p.estat
FROM partits p
JOIN equips e1 ON p.id_equip_local = e1.id
JOIN equips e2 ON p.id_equip_visit = e2.id
ORDER BY p.data_partit DESC
LIMIT 5
";

$result = $conn->query($sql);
?>

<table>
    <tr>
        <th>Data</th>
        <th>Partit</th>
        <th>Resultat</th>
        <th>Estat</th>
    </tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['data_partit']; ?></td>
    <td><?php echo $row['local']." vs ".$row['visitant']; ?></td>
    <td>
        <?php 
        if($row['estat'] == 'jugat'){
            echo $row['gols_local']." - ".$row['gols_visitant'];
        } else {
            echo "-";
        }
        ?>
    </td>
    <td><?php echo $row['estat']; ?></td>
</tr>
<?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>