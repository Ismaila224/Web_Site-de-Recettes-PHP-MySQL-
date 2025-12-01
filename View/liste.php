<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Publics/Style/styleLi.css">
    <title>Liste des recettes</title>
</head>
<body>
    <div class="pNave" style="background-image: url(../Publics/Photo/1.jpeg);background-size: cover;">
        <nav>
            <div class="pat1">
                <h1>CookUp</h1>
                <h3><a href="monCompte.php">Gestion de compte</a></h3>
                <h3><a href="acceil.php">Acceil</a></h3>
                <h3><a href="article.php">Ajouter</a></h3>
            </div>
            <div class="typeCat">
                <h1>Plat:</h1>
                <h5><a href="#entree">Entrée</a></h5>
                <h5><a href="#principale">Principale</a></h5>
                <h5><a href="#dessert">Dessert</a></h5>
                <h5><a href="#autre">Autre</a></h5>
            </div>
            <div class="pat2">
                <input type="text" placeholder="Search" class="inputPart2" id="recherche">
            </div>
        </nav>
        <div class="corps">
            <h1 class="titreA" style="color: white;">
              
            </h1>
        </div>
    </div>
        <p id="entree"></p>
        <p>...........</p>
    <h1 style="margin-left: 38%; color:white; margin-top: 55px;" id="entree">Categorie: Plat d'entrée</h1>
    <img src="../Publics/Photo/167be89b-c124-442f-8a37-a30278375349.jpeg" alt="" class="imgC">
<div class="recettes-container">
     <?php 

 ?>
<?php
require_once("../Model/bd.php");
$pdo = openConnection();
$recettes = getAllRecette();
 foreach ($recettes as $recette): ?>

    <?php if($recette['category']=="entrée"){ ?>
    <?php
        $recette_id = $recette['id'];
        $images = json_decode($recette['images'], true);
        $imagePath = "../Publics/Photo/" . ($images[0] ?? "default.jpg");

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE recette_id = ? AND is_like = 1");
        $stmt->execute([$recette_id]);
        $likeCount = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM commentaires WHERE recette_id = ?");
        $stmt->execute([$recette_id]);
        $commentCount = $stmt->fetchColumn();
    ?>
    <div class="recette-card">
        <div class="recette-image">
            <img src="<?= htmlspecialchars($imagePath) ?>" alt="Recette">
        </div>
        <div class="recette-content">
            <div class="recette-title"><?= htmlspecialchars($recette['title']) ?></div>
        </div> 
            <div class="recette-actions">
                <form method="post" action="like.php" style="display:inline;">
                    <input type="hidden" name="recette_id" value="<?= $recette_id ?>">
                    <button type="submit" class="like-btn">❤️ Like (<?= $likeCount ?>)</button>
                </form>

                <form method="get" action="commentaire.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="comment-btn">💬 Commentaires (<?= $commentCount ?>)</button>
                </form>

                <form method="get" action="voir.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="view-btn">👁️ Voir</button>
                </form>
            </div>
    </div>
   <?php } ?>
<?php endforeach; ?>
</div>
        <p id="principale"></p>
        <p>...........</p>
    <h1 style="margin-left: 38%; color:white; margin-top: 55px;" id="principale">Categorie: Plat pricipale</h1>
    <img src="../Publics/Photo/1843ea25-397c-42a9-b697-275bfb3f10b1.jpeg" alt="" class="imgC">
<div class="recettes-container">
<?php
require_once("../Model/bd.php");
$pdo = openConnection();
$recettes = getAllRecette();
 foreach ($recettes as $recette): ?>
    <?php if($recette['category']=="plat"){ ?>
    <?php
        $recette_id = $recette['id'];
        $images = json_decode($recette['images'], true);
        $imagePath = "../Publics/Photo/" . ($images[0] ?? "default.jpg");

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE recette_id = ? AND is_like = 1");
        $stmt->execute([$recette_id]);
        $likeCount = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM commentaires WHERE recette_id = ?");
        $stmt->execute([$recette_id]);
        $commentCount = $stmt->fetchColumn();
    ?>
    <div class="recette-card">
        <div class="recette-image">
            <img src="<?= htmlspecialchars($imagePath) ?>" alt="Recette">
        </div>
            <div class="recette-content">
            <div class="recette-title"><?= htmlspecialchars($recette['title']) ?></div>
        </div> 
            <div class="recette-actions">
                <form method="post" action="like.php" style="display:inline;">
                    <input type="hidden" name="recette_id" value="<?= $recette_id ?>">
                    <button type="submit" class="like-btn">❤️ Like (<?= $likeCount ?>)</button>
                </form>

                <form method="get" action="commentaires.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="comment-btn">💬 Commentaires (<?= $commentCount ?>)</button>
                </form>

                <form method="get" action="voir.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="view-btn">👁️ Voir</button>
                </form>
            </div>
    </div>
   <?php } ?>
<?php endforeach; ?>
</div>
        <p id="dessert"></p>
        <p>...........</p>
    <h1 style="margin-left: 38%; color:white; margin-top: 55px;" id="dessert">Categorie: Dessert</h1>
    <img src="../Publics/Photo/Envie de douceurs sans passer des heures en….jpeg" alt="" class="imgC">
<div class="recettes-container">
<?php
require_once("../Model/bd.php");
$pdo = openConnection();
$recettes = getAllRecette();
 foreach ($recettes as $recette): ?>
    <?php if($recette['category']=="dessert"){ ?>
    <?php
        $recette_id = $recette['id'];
        $images = json_decode($recette['images'], true);
        $imagePath = "../Publics/Photo/" . ($images[0] ?? "default.jpg");

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE recette_id = ? AND is_like = 1");
        $stmt->execute([$recette_id]);
        $likeCount = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM commentaires WHERE recette_id = ?");
        $stmt->execute([$recette_id]);
        $commentCount = $stmt->fetchColumn();
    ?>
    <div class="recette-card">
        <div class="recette-image">
            <img src="<?= htmlspecialchars($imagePath) ?>" alt="Recette">
        </div>
            <div class="recette-content">
            <div class="recette-title"><?= htmlspecialchars($recette['title']) ?></div>
        </div> 
            <div class="recette-actions">
                <form method="post" action="like.php" style="display:inline;">
                    <input type="hidden" name="recette_id" value="<?= $recette_id ?>">
                    <button type="submit" class="like-btn">❤️ Like (<?= $likeCount ?>)</button>
                </form>

                <form method="get" action="commentaires.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="comment-btn">💬 Commentaires (<?= $commentCount ?>)</button>
                </form>

                <form method="get" action="voir.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="view-btn">👁️ Voir</button>
                </form>
            </div>
    </div>
   <?php } ?>
<?php endforeach; ?>
</div>
        <p id="autre"></p>
        <p>...........</p>
    <h1 style="margin-left: 38%; color:white; margin-top: 55px;" >Categorie: Plat d'entrée</h1>
    <img src="../Publics/Photo/167be89b-c124-442f-8a37-a30278375349.jpeg" alt="" class="imgC">
<div class="recettes-container">
<?php
require_once("../Model/bd.php");
$pdo = openConnection();
$recettes = getAllRecette();
 foreach ($recettes as $recette): ?>
    <?php if($recette['category']=="autre"){ ?>
    <?php
        $recette_id = $recette['id'];
        $images = json_decode($recette['images'], true);
        $imagePath = "../Publics/Photo/" . ($images[0] ?? "default.jpg");

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE recette_id = ? AND is_like = 1");
        $stmt->execute([$recette_id]);
        $likeCount = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM commentaires WHERE recette_id = ?");
        $stmt->execute([$recette_id]);
        $commentCount = $stmt->fetchColumn();
    ?>
    <div class="recette-card">
        <div class="recette-image">
            <img src="<?= htmlspecialchars($imagePath) ?>" alt="Recette">
        </div>
            <div class="recette-content">
            <div class="recette-title"><?= htmlspecialchars($recette['title']) ?></div>
        </div> 
            <div class="recette-actions">
                <form method="post" action="like.php" style="display:inline;">
                    <input type="hidden" name="recette_id" value="<?= $recette_id ?>">
                    <button type="submit" class="like-btn">❤️ Like (<?= $likeCount ?>)</button>
                </form>

                <form method="get" action="commentaires.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="comment-btn">💬 Commentaires (<?= $commentCount ?>)</button>
                </form>

                <form method="get" action="voir.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="view-btn">👁️ Voir</button>
                </form>
            </div>
    </div>
   <?php } ?>
<?php endforeach; ?>
</div>
