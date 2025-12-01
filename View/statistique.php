<?php
session_start();
require_once("../Model/bd.php");
$pdo = openConnection();
$stmt = $pdo->query("
    SELECT r.id, r.title, COUNT(l.id) AS likes 
    FROM recettes r 
    LEFT JOIN likes l ON r.id = l.recette_id AND l.is_like = 1 
    GROUP BY r.id 
    ORDER BY likes DESC 
    LIMIT 1
");
$topLike = $stmt->fetch();
$stmt = $pdo->query("
    SELECT r.id, r.title, COUNT(c.id) AS comments 
    FROM recettes r 
    LEFT JOIN commentaires c ON r.id = c.recette_id 
    GROUP BY r.id 
    ORDER BY comments DESC 
    LIMIT 1
");
$topComment = $stmt->fetch();
$stmt = $pdo->query("SELECT COUNT(*) FROM utilisateurs");
$totalUsers = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM recettes");
$totalRecettes = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="../Publics/Style/styleLi.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        .dashboard {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 260px;
        }

        .card h2 {
            color: #3498db;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 16px;
            color: #555;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #3498db;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="pNave">
        <nav>
            <h1>CookUp</h1>
            <div class="pat1">
                
                <h3><a href="monCompte.php">Gestion de compte</a></h3>
                <h3><a href="user.php">liste utilisateurs</a></h3>
                <h3><a href="article.php">Ajouter</a></h3>
                <h3><a href="liste.php">Recettes</a></h3>
                <h3><a href="acceil.php">statistique</a></h3>
            </div>
            <div class="pat2">
                <input type="text" placeholder="Search" class="inputPart2" id="recherche">
            </div>
        </nav>
    </div>
    <h1>📊 Tableau de Bord</h1>
    <div class="dashboard">
        <div class="card">
            <h2>🏆 Recette la plus likée</h2>
            <p><?= htmlspecialchars($topLike['title']) ?> (<?= $topLike['likes'] ?> likes)</p>
        </div>

        <div class="card">
            <h2>💬 Recette la plus commentée</h2>
            <p><?= htmlspecialchars($topComment['title']) ?> (<?= $topComment['comments'] ?> commentaires)</p>
        </div>

        <div class="card">
            <h2>👥 Utilisateurs</h2>
            <p><?= $totalUsers ?> membres inscrits</p>
        </div>

        <div class="card">
            <h2>📋 Recettes</h2>
            <p><?= $totalRecettes ?> recettes publiées</p>
        </div>
    </div>
</body>
</html>
