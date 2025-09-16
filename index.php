<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "carnet_adresses");

// Vérification de la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupérer tous les contacts
$sql = "SELECT * FROM contacts";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Carnet d'Adresses</title>
</head>
<body>
    <h1>Liste des Contacts</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nom']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['telephone']; ?></td>
                <td>.
                    <a href="modifier.php?id=<?php echo $row['id']; ?>">Modifier</a> |
                    <a href="supprimer.php?id=<?php echo $row['id']; ?>">Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2>Ajouter un Contact</h2>
    <form method="POST" action="ajouter.php">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br>
        <label>Email :</label><br>
        <input type="email" name="email" required><br>
        <label>Téléphone :</label><br>
        <input type="text" name="telephone"><br><br>
        <button type="submit">Ajouter</button>
    </form>
</body>
</html>

<?php $conn->close(); ?>
