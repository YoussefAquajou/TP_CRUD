<?php
require_once 'connexion.php';

// Vérifier si un ID est passé en paramètre
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Récupérer les informations actuelles de l'étudiant
$sql = "SELECT * FROM etudiants WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Étudiant non trouvé.");
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $filiere = $_POST['filiere'];

    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($filiere)) {
        $update_sql = "UPDATE etudiants SET nom = :nom, prenom = :prenom, email = :email, filiere = :filiere WHERE id = :id";
        $update_stmt = $pdo->prepare($update_sql);
        $update_stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':filiere' => $filiere,
            ':id' => $id
        ]);

        header("Location: index.php");
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
</head>
<body>
    <h2>Modifier l'étudiant n°<?= htmlspecialchars($etudiant['id']) ?></h2>
    
    <?php if (isset($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>

    <form method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required><br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required><br><br>

        <label>Email :</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required><br><br>

        <label>Filière :</label><br>
        <input type="text" name="filiere" value="<?= htmlspecialchars($etudiant['filiere']) ?>" required><br><br>

        <button type="submit">Enregistrer les modifications</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>