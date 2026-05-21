<?php
include 'db.php';
include 'header.php';

$sql = "SELECT * FROM equips";
$result = $conn->query($sql);
?>


<h2>Llista d'Equips</h2>

<a href="nou_equip.php">➕ Afegir nou equip</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Ciutat</th>
        <th>Any fundació</th>
        <th>Colors</th>
        <th>Accions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nom']; ?></td>
        <td><?php echo $row['ciutat']; ?></td>
        <td><?php echo $row['any_fundacio']; ?></td>
        <td><?php echo $row['colors']; ?></td>
        <td>
            <a href="editar_equip.php?id=<?php echo $row['id']; ?>">✏️ Editar</a>
            |
            <a href="borrar_equip.php?id=<?php echo $row['id']; ?>" 
               onclick="return confirm('Segur que vols eliminar aquest equip?')">
               ❌ Borrar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>