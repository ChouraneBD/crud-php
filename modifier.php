<?php
$conn = new mysqli("localhost", "root", "", "carnet_adresses");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM contacts WHERE id = $id");
    $contact = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $sql = "UPDATE contacts SET nom='$nom', email='$email', telephone='$telephone' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
    } else {
        echo "Erreur : " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Contact</title>
</head>
<body>
    <h1>Modifier Contact</h1>
    <form method="POST" action="modifier.php">
        <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?php echo $contact['nom']; ?>" required><br>
        <label>Email :</label><br>
        <input type="email" name="email" value="<?php echo $contact['email']; ?>" required><br>
        <label>Téléphone :</label><br>
        <input type="text" name="telephone" value="<?php echo $contact['telephone']; ?>"><br><br>
        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
