<?php
include "inc/db.php";

if($_POST){
    $name = $_POST['name'];
    $date = $_POST['date'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("INSERT INTO events(name,date,location) VALUES(:name,:date,:location)");
    $stmt->execute([
        ':name' => $name,
        ':date' => $date,
        ':location' => $location
    ]);

    echo "<p>Événement créé avec succès !</p>";
}
?>
<form method="POST">
    <input type="text" name="name" placeholder="Nom de l'événement" required>
    <input type="date" name="date" required>
    <input type="text" name="location" placeholder="Lieu" required>
    <button type="submit">Créer l'événement</button>
</form>
