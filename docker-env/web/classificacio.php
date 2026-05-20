<?php
include 'db.php';
include 'header.php';

// Consulta para calcular clasificación
$sql = "
SELECT 
    e.id,
    e.nom,
    
    COUNT(p.id) AS jugats,

    SUM(
        CASE 
            WHEN (p.id_equip_local = e.id AND p.gols_local > p.gols_visitant)
              OR (p.id_equip_visit = e.id AND p.gols_visitant > p.gols_local)
            THEN 1 ELSE 0 
        END
    ) AS victories,

    SUM(
        CASE 
            WHEN p.gols_local = p.gols_visitant 
            THEN 1 ELSE 0 
        END
    ) AS empats,

    SUM(
        CASE 
            WHEN (p.id_equip_local = e.id AND p.gols_local < p.gols_visitant)
              OR (p.id_equip_visit = e.id AND p.gols_visitant < p.gols_local)
            THEN 1 ELSE 0 
        END
    ) AS derrotes,

    SUM(
        CASE 
            WHEN p.id_equip_local = e.id THEN p.gols_local
            WHEN p.id_equip_visit = e.id THEN p.gols_visitant
            ELSE 0
        END
    ) AS gols_favor,

    SUM(
        CASE 
            WHEN p.id_equip_local = e.id THEN p.gols_visitant
            WHEN p.id_equip_visit = e.id THEN p.gols_local
            ELSE 0
        END
    ) AS gols_contra,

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

ORDER BY punts DESC, (gols_favor - gols_contra) DESC
";

$result = $conn->query($sql);
?>

<h2>Classificació</h2>

<table>
    <tr>
        <th>#</th>
        <th>Equip</th>
        <th>PJ</th>
        <th>V</th>
        <th>E</th>
        <th>D</th>
        <th>GF</th>
        <th>GC</th>
        <th>DG</th>
        <th>Punts</th>
    </tr>

<?php 
$pos = 1;
while($row = $result->fetch_assoc()): 
?>
<tr>
    <td><?php echo $pos++; ?></td>
    <td><?php echo $row['nom']; ?></td>
    <td><?php echo $row['jugats']; ?></td>
    <td><?php echo $row['victories']; ?></td>
    <td><?php echo $row['empats']; ?></td>
    <td><?php echo $row['derrotes']; ?></td>
    <td><?php echo $row['gols_favor']; ?></td>
    <td><?php echo $row['gols_contra']; ?></td>
    <td><?php echo $row['gols_favor'] - $row['gols_contra']; ?></td>
    <td><strong><?php echo $row['punts']; ?></strong></td>
</tr>
<?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>