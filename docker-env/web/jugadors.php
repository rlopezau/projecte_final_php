<?php
include 'db.php';
include 'header.php';

// JOIN para obtener nombre del equipo
$sql = "SELECT jugadors.*, equips.nom AS equip_nom 
        FROM jugadors
        LEFT JOIN equips ON jugadors.id_equip = equips.id";

$result = $conn->query($sql);
?>


<h2>Llista de Jugadors</h2>

<a href="nou_jugador.php">➕ Afegir nou jugador</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Posició</th>
        <th>Dorsal</th>
        <th>Data naixement</th>
        <th>Equip</th>
        <th>Accions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nom']; ?></td>
        <td><?php echo $row['posicio']; ?></td>
        <td><?php echo $row['dorsal']; ?></td>
        <td><?php echo $row['data_naix']; ?></td>
        <td><?php echo $row['equip_nom']; ?></td>
        <td>
            <a href="editar_jugador.php?id=<?php echo $row['id']; ?>">✏️ Editar</a>
            |
            <a href="borrar_jugador.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Segur que vols eliminar aquest jugador?')">
               ❌ Borrar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>