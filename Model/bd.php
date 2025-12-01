<?php

  
    function openConnection(){
        $host = "localhost";
        $dbname="recette_db";
        $username="root";
        $pasword="";
        try {
            $conn = new PDO("mysql:host=$host;dbname=$dbname",$username,$pasword);
            $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            return $conn;
        } catch (PDOException $e) {
            die("Probleme ".$e->getMessage());
        }
    }
    function AjoutUtilisatur($nom,$pass,$email,$image,$bio){
        $sql = "INSERT INTO utilisateurs (username,password,email,image,bio) VALUES (?,?,?,?,?)";
        $conn = openConnection();
        $preparation = $conn->prepare($sql);
        $preparation->execute([$nom,$pass,$email,$image,$bio]);
    }
    function connectU($nom, $password) {
        $conn = openConnection();
        $sql = "SELECT * FROM utilisateurs WHERE username = ?";
        $nomU = $conn->prepare($sql);
        $nomU->execute([$nom]);
        $user = $nomU->fetch();
        if ($user) {
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header('location:../View/acceil.php');
            } else {
                header('location:../View/index.php');
            }
        } else {
            header('location:../View/index.php');
        }
    }
    
    function AjoutRecette($user_id, $title, $description, $category, $prep_time, $difficulty, $ingredients, $steps, $images, $tags){
        $sql = "INSERT INTO recettes (user_id, title, description, category, prep_time, difficulty, ingredients, steps, images, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $conn = openConnection();
        $preparation = $conn->prepare($sql);
        $preparation->execute([$user_id, $title, $description, $category, $prep_time, $difficulty, $ingredients, $steps, $images, $tags]);
        return true;
    }
    function getAllRecette(){
        $sql = "SELECT * FROM recettes";
        $cn = openConnection();
        $articles = $cn->query($sql);
        return $articles->fetchAll();
    }
    function gatAllCompte(){
        $sql = "SELECT * FROM utilisateurs";
        $cn = openConnection();
        $articles = $cn->query($sql);
        return $articles->fetchAll();
    }
    function getcomtByID($article_id){
        $sql = "SELECT * FROM commentaires WHERE recette_id=?";
        $conn = openConnection();
        $preparation = $conn->prepare($sql);
        $preparation->execute([$article_id]);
        $result = $preparation->fetchAll(); 
        return $result; 
    }
    function updateComt($content,$id){
        $conn = openConnection();
        $sql = "UPDATE commentaires SET content=? WHERE id=?";
        $preparation = $conn->prepare($sql);
        $preparation->execute([$content,$id]);
        return 1;
    }
    function Ajoutciomment($content,$auteur_id,$article_id){
        $sql = "INSERT INTO commentaires (content,recette_id,user_id) VALUES (?,?,?)";
        $conn = openConnection();
        $preparation = $conn->prepare($sql);
        $preparation->execute([$content,$auteur_id,$article_id]);
        return true;
    }
    function Ajoutcomment($content, $user_id, $recette_id) {
    $sql = "INSERT INTO commentaires (content, recette_id, user_id) VALUES (?, ?, ?)";
    $conn = openConnection();
    $preparation = $conn->prepare($sql);
    return $preparation->execute([$content, $recette_id, $user_id]);
    }
    function deleteComt($id){
    $sql = "DELETE FROM commentaires WHERE id=?";
    $conn = openConnection();
    $preparation = $conn->prepare($sql);
    $preparation->execute([$id]);
    }
    
?>


