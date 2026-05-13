<?php
require_once 'connexion.php';

// Récupérer tous les étudiants
$sql = "SELECT * FROM etudiants";
$stmt = $pdo->query($sql);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des étudiants</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Liste des étudiants</h2>
    <a href="ajouter.php">Ajouter un étudiant</a><br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <!-- htmlspecialchars est utilisé pour la sécurité (éviter les failles XSS) -->
                <td><?= htmlspecialchars($etudiant['id']) ?></td>
                <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                <td><?= htmlspecialchars($etudiant['email']) ?></td>
                <td><?= htmlspecialchars($etudiant['filiere']) ?></td>
                <td>
                    <a href="modifier.php?id=<?= $etudiant['id'] ?>">Modifier</a> |
                    <!-- Utilisation de onclick pour confirmer la suppression -->
                    <a href="supprimer.php?id=<?= $etudiant['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>