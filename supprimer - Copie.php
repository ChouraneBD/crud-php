<?php
$conn = new mysqli("localhost", "root", "", "carnet_adresses");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM contacts WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: index.php");
    } else {
        echo "Erreur : " . $conn->error;
    }
}

$conn->close();
?>
