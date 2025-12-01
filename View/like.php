<?php
session_start();
require_once("../Model/bd.php");
$pdo = openConnection();

if (!isset($_SESSION['user_id'])) {
    die("Connectez-vous pour liker.");
}

$user_id = $_SESSION['user_id'];
$recette_id = $_POST['recette_id'];

$stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND recette_id = ?");
$stmt->execute([$user_id, $recette_id]);
$like = $stmt->fetch();

if (!$like) {
    $stmt = $pdo->prepare("INSERT INTO likes (user_id, recette_id, is_like) VALUES (?, ?, 1)");
    $stmt->execute([$user_id, $recette_id]);
}

header("Location: liste.php");
exit;
