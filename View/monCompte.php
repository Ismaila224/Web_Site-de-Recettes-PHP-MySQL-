<?php
session_start();
require_once("../Model/bd.php");
$pdo = openConnection();
$userListe = gatAllCompte(); 
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>mon compte</title>
    <style>
        body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f2f2f2;
}

nav {
    background-color: rgb(16, 129, 69);
    padding: 15px 30px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

nav h1 {
    font-size: 28px;
    margin: 0;
    color: #ecf0f1;
}

.pat1 h3 {
    display: inline-block;
    margin: 0 15px;
}

.pat1 h3 a {
    color: #ecf0f1;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.pat1 h3 a:hover {
    color: #1abc9c;
}

.pat2 input {
    padding: 7px 15px;
    border-radius: 20px;
    border: none;
    width: 200px;
}

.recettes-container {
    margin: 30px auto;
    max-width: 800px;
    padding: 20px;
}

.pabout {
    display: flex;
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 25px;
    gap: 25px;
    align-items: center;
    justify-content: center;
    margin-top: 150px;
}

.imgAbout img {
    width: 180px;
    height: 180px;
    border-radius: 100%;
    object-fit: cover;
    border: 4px solid #2ecc71;
}

.corpAbout {
    flex: 1;
}

.recette-title {
    font-size: 24px;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 10px;
}

.recette-bio {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
    white-space: pre-line;
}
.actions {
    margin-top: 20px;
}

.actions button {
    padding: 10px 15px;
    margin-right: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    transition: background 0.3s;
}

.btn-modifier {
    background-color: #2980b9;
    color: #fff;
}

.btn-modifier:hover {
    background-color: #1c5984;
}

.btn-deconnexion {
    background-color: #e74c3c;
    color: white;
}

.btn-deconnexion:hover {
    background-color: #c0392b;
}

    </style>
</head>
<body>
      
        <nav>
            <h1>CookUp</h1>
            <div class="pat1">
                <h3><a href="acceil.php">Acceil</a></h3>
                <h3><a href="user.php">liste utilisateurs</a></h3>
                <h3><a href="article.php">Ajouter</a></h3>
                <h3><a href="liste.php">Recettes</a></h3>
            </div>
            <div class="pat2">
                <input type="text" placeholder="Search" class="inputPart2" id="recherche">
            </div>
        </nav>
    </div>
    <div class="recettes-container">
    <?php foreach ($userListe as $user): ?>
         <?php if($user['id']==$user_id){ ?>
        <?php
            $imagePath = "../Publics/Photo/" . (!empty($user['image']) ? $user['image'] : "default.jpg");
        ?>
        <div class="pabout" style="background-color: white;">
            <div class="imgAbout">
                <img src="<?= htmlspecialchars($imagePath) ?>" alt="Utilisateur">
            </div>
            <div  class="corpAbout">
                <div class="recette-title">
                   NON: <?= htmlspecialchars($user['username']) ?>
                </div>
                <div class="recette-bio">
                    EAMAIL:  <?= nl2br(htmlspecialchars($user['email'])) ?>
                </div>
                <div class="recette-bio">
                   BIO: <?= nl2br(htmlspecialchars($user['bio'])) ?>
                </div>
            </div>
            <div class="actions">
                <form action="modifierCompte.php" method="get" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                    <button type="submit" class="btn-modifier">✏️ Modifier</button>
                </form>
                <form action="index.php" method="post" style="display: inline;">
                    <button type="submit" class="btn-deconnexion">🚪 Déconnexion</button>
                </form>
            </div>
           
        </div>
        <?php } ?>
    <?php endforeach; ?>
    </div>
</body>
</html>
