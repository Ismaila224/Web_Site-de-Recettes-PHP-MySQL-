<?php
session_start();
require_once("../Model/bd.php");
$pdo = openConnection();
$userListe = gatAllCompte(); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Publics/Style/styleLi.css">
    <title>Liste des utilisateurs</title>
</head>
<body>
    <div class="pNave" style="background-image: url(../Publics/Photo/1.jpeg);background-size: cover;">
        <nav>
            <div class="pat1">
                <h1>CookUp</h1>
                <h3><a href="monCompte.php">Gestion de compte</a></h3>
                <h3><a href="acceil.php">Accueil</a></h3>
            </div>
            <div class="pat2">
                <input type="text" placeholder="Search" class="inputPart2" id="recherche">
            </div>
        </nav>
    </div>
        <p>...........</p>
    <div class="recettes-container">
    <?php foreach ($userListe as $user): ?>
        <?php
            $imagePath = "../Publics/Photo/" . (!empty($user['image']) ? $user['image'] : "default.jpg");
        ?>
        <div class="recette-card">
            <div class="recette-image">
                <img src="<?= htmlspecialchars($imagePath) ?>" alt="Utilisateur">
            </div>
            <div class="recette-title">
                <?= htmlspecialchars($user['username']) ?>
            </div>
            <div class="recette-bio">
                <?= nl2br(htmlspecialchars($user['bio'])) ?>
            </div>
            <div class="recette-actions">
                <form method="get" action="voirPubUse.php" style="display:inline;">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <button type="submit" class="view-btn">👁️ Voir ses recettes</button>
                </form>
            </div>
           
        </div>
    <?php endforeach; ?>
    </div>
</body>
</html>
