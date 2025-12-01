<?php
session_start();
require_once("../Model/bd.php");
$pdo = openConnection();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Publics/Style/styleLi.css">
    <title>Détail de la recette</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f2f2f2;
        }

       

        .recettes-container {
            display: flex;
            justify-content: center;
            padding: 40px;
        }

        .recette-card {
            display: flex;
            flex-wrap: wrap;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
        }

        .recette-image {
            flex: 1 1 300px;
        }

        .recette-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recette-content {
            flex: 2 1 400px;
            padding: 25px;
        }

        .recette-title {
            margin-bottom: 12px;
            font-size: 16px;
            color: #34495e;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 6px;
        }

        .recette-actions {
            width: 100%;
            padding: 25px;
            background-color: #f8f8f8;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recette-actions input[type="text"] {
            padding: 8px;
            width: 300px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .comment-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }

        .comment-btn:hover {
            background-color: #2980b9;
        }

        @media (max-width: 768px) {
            .recette-card {
                flex-direction: column;
            }

            .recette-image,
            .recette-content {
                flex: 1 1 100%;
            }

            .recette-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .recette-actions input[type="text"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="pNave" style="background-image: url(../Publics/Photo/1.jpeg); background-size: cover;">
        <nav>
            <div class="pat1">
                <h1>CookUp</h1>
                <h3><a href="monCompte.php">Gestion de compte</a></h3>
                <h3><a href="acceil.php">Accueil</a></h3>
                <h3><a href="article.php">Ajouter</a></h3>
            </div>
            <div class="pat2">
                <input type="text" placeholder="Search" class="inputPart2" id="recherche">
            </div>
        </nav>
    </div>

    <div class="recettes-container">
        <?php
        require_once("../Model/bd.php");
        $pdo = openConnection();
        $recettes = getAllRecette();
        $IDR = $_GET['id'];

        foreach ($recettes as $recette):
            if ($recette['id'] == $IDR):
                $recette_id = $recette['id'];
                $images = json_decode($recette['images'], true);
                $imagePath = "../Publics/Photo/" . ($images[0] ?? "default.jpg");
        ?>
        <div class="recette-card">
            <div class="recette-image">
                <img src="<?= htmlspecialchars($imagePath) ?>" alt="Recette">
            </div>
            <div class="recette-content">
                <div class="recette-title"><strong>Titre :</strong> <?= htmlspecialchars($recette['title']) ?></div>
                <div class="recette-title"><strong> Description :</strong> <?= htmlspecialchars($recette['description']) ?></div>
                <div class="recette-title"><strong> Catégorie :</strong> <?= htmlspecialchars($recette['category']) ?></div>
                <div class="recette-title"><strong> Temps de préparation :</strong> <?= htmlspecialchars($recette['prep_time']) ?></div>
                <div class="recette-title"><strong> Difficulté :</strong> <?= htmlspecialchars($recette['difficulty']) ?></div>
                <div class="recette-title"><strong> Ingrédients :</strong> <?= nl2br(htmlspecialchars($recette['ingredients'])) ?></div>
                <div class="recette-title"><strong> Étapes :</strong> <?= nl2br(htmlspecialchars($recette['steps'])) ?></div>
                <div class="recette-title"><strong>Tags :</strong> <?= htmlspecialchars($recette['tags']) ?></div>
            </div>
            <div class="recette-actions">
                <form method="post" action="../Controller/traitement.php">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <input type="text" name="Comment" placeholder="Écrire un commentaire..." required>
                    <button type="submit" class="comment-btn" name="EnregC">💬 Commenter</button>
                </form>
                <form method="get" action="commentaire.php">
                    <input type="hidden" name="id" value="<?= $recette_id ?>">
                    <button type="submit" class="comment-btn">💬voir</button>
                </form>
            </div>

        </div>
        <?php
            endif;
        endforeach;
        ?>
    </div>
</body>
</html>
