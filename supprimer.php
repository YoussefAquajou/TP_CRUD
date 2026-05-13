<?php
require_once 'connexion.php';

// Vérifier si un ID est bien fourni dans l'URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Préparer et exécuter la requête de suppression
    $sql = "DELETE FROM etudiants WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}

// Rediriger vers la page index.php dans tous les cas
header("Location: index.php");
exit();
?>