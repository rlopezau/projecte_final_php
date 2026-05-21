<?php include 'db.php'; include 'header.php'; ?>

<h2>Nou equip</h2>

<form method="POST">
Nom: <input type="text" name="nom" required><br>
Ciutat: <input type="text" name="ciutat" required><br>
Any fundació: <input type="number" name="any"><br>
Colors: <input type="text" name="colors"><br>


<button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $stmt = $conn->prepare("INSERT INTO equips (nom, ciutat, any_fundacio, colors) VALUES (?,?,?,?)");
    $stmt->bind_param("ssis",
        $_POST['nom'],
        $_POST['ciutat'],
        $_POST['any'],
        $_POST['colors']
    );

    if($stmt->execute()){
        echo "Equip creat!";
    } else {
        echo "Error (potser nom duplicat)";
    }
}
?>

<?php include 'footer.php'; ?>