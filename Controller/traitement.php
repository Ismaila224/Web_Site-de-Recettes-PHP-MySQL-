<?php
    require_once('../Model/bd.php');
    session_start();

    if(isset($_POST["ajouter"])){
        $nom = htmlspecialchars($_POST["nom"]);
        $password = htmlspecialchars( $_POST["password"]);
        $email = htmlspecialchars($_POST["email"]);
        $bio = $_POST['bio'];
        $imageName = null;
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid("user_", true) . '.' . $ext;
            $uploadPath = '../Publics/Photo/' . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        }

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        AjoutUtilisatur($nom,$hashed_password,$email,$imageName,$bio);
        echo "Bien ajouter <br>";
    }
    
    if(isset($_POST["connecter"])){
            $nom = $_POST["nom"];
            $password = $_POST["passw"];
            connectU($nom, $password);
    }
    

if(isset($_POST["Enreg"])){
    session_start();
    if (!isset($_SESSION['user_id'])) {
        die("Utilisateur non connecté !");
    }
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $categorie = $_POST['categorie'];
    $temps = $_POST['temps'];
    $difficulte = $_POST['difficulte'];
    $ingredients = json_encode(array_map(null, $_POST['ingredient'], $_POST['quantite']));
    $steps = json_encode($_POST['etape']);
    $tags = json_encode(array_filter($_POST['tag']));
    $imageName = null;
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid("user_", true) . '.' . $ext;
            $uploadPath = '../Publics/Photo/' . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        }
    $images = json_encode([$imageName]);
    $userID = $_SESSION['user_id'];
    if (AjoutRecette($userID, $titre, $description, $categorie, $temps, $difficulte, $ingredients, $steps, $images, $tags)) {
        echo "Article ajouté avec succès !";
        header('location:../View/liste.php');
    } else {
        echo "Échec de l'ajout du projet.";
        echo "$titre";
        
    }
}
function getAllComptes(){
    $result = findprojet();
    return $result;
}
function getCompte($id){
    $compte = getCompteByID($id);
    return $compte;
}
if(isset($_POST["EnregT"])){
    $titreT = $_POST["nomT"];
    $descripT = $_POST["DescT"];
    $date = $_POST["DateT"];
    $statutT = $_POST["StatutT"];
    $id=1;
    if (AjoutTaches($titreT,$descripT,$date,$statutT,$id)) {
        echo "Projet ajouté avec succès !";
        header('location:../View/tache.php');
    } else {
        echo "Échec de l'ajout du projet.";
    }
}
if(isset($_GET['idA']))
    {
        $id = $_GET['idA'];
        deleteArtice($id);
        header("location:../View/article.php");
    }
if (isset($_POST["EnregC"])) {
    $userID = $_SESSION['user_id'];
    $comment = $_POST["Comment"];
    $recette_id = $_POST["id"];

    if (Ajoutcomment($comment, $userID, $recette_id)) {
        header("Location: ../View/voir.php?id=" . $recette_id);
        exit;
    } else {
        echo "Erreur lors de l'enregistrement du commentaire.";
    }
}
if(isset($_GET['idc']))
    {
        $id = $_GET['idc'];
        deleteComt($id) ;
        header("location:../View/voir.php");
    }

if(isset($_POST["ModifC"])){
    $modifC = $_POST["modifC"];
    $id = $_POST["idC"];
    if(updateComt($modifC,$id)){
        header("location:../View/article.php");
    } 
}

?>