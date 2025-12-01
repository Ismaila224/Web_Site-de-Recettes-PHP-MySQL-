<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Publics/Style/styleAn.css">
    <link rel="stylesheet" href="../Publics/Style/stylearticle.css">
</head>
<body>
    <nav>
        <div class="pat1">
            <h1>GESTION DES PROJET</h1>
            <h3><a href="monCompte.php">Gestion de compte</a></h3>
            <h3><a href="acceil.php">Acceil</a></h3>
            <h3><a href="liste.php">Recettes</a></h3>
        </div>
        <div class="pat2">
            <input type="text" placeholder="Search" class="inputPart2" id="recherche">
        </div>
    </nav>
    <div class="corp">      
                    <form method="post" action="../Controller/traitement.php" enctype="multipart/form-data">
                        <div class="divIN">

                        </div>
                        <div class="divIN">
                            <label for="">Description et Titre</label>
                            <input type="text" name="titre" placeholder="Titre de la recette" required>
                            <textarea name="description" placeholder="Description" required></textarea>
                        </div>
                        <div class="divIN">
                            <label for="">Categorie de la recette</label>
                            <select name="categorie" required>
                                <option value="entrée">Entrée</option>
                                <option value="plat">Plat</option>
                                <option value="dessert">Dessert</option>
                                <option value="autre">Autre</option>
                            </select>
                            <label for="">difficulté de preparation</label>
                             <select name="difficulte" required>
                            <option value="facile">Facile</option>
                            <option value="moyen">Moyen</option>
                            <option value="difficile">Difficile</option>
                        </select>
                        </div>
                        <div class="divIN">
                            <label for="">Temps de preparation</label>
                        <input type="number" name="temps" placeholder="Temps (en minutes)" required>
                        </div>
                        <div class="divIN">
                            <h3>Ingrédients</h3>
                        <div id="ingredients">
                            <div>
                                <input type="text" name="ingredient[]" placeholder="Nom ingrédient">
                                <input type="text" name="quantite[]" placeholder="Quantité">
                            </div>
                        </div>
                        <button type="button" onclick="ajouterIngredient()"> Ajouter ingrédient</button>
                        </div>
                        <div class="divIN">
                            <h3>Étapes de préparation</h3>
                            <div id="etapes">
                                <div><input type="text" name="etape[]" placeholder="Étape 1"></div>
                            </div>
                            <button type="button" onclick="ajouterEtape()"> Ajouter étape</button>

                        </div>
                        <div class="dicIN">
                            <h3>Tags</h3>
                        <div id="tags">
                            <div><input type="text" name="tag[]" placeholder="Tag ex: vegan"></div>
                        </div>
                        <button type="button" onclick="ajouterTag()"> Ajouter tag</button>

                        </div>
                        <div class="dicIN">
                            <h3>Images</h3>
                        <div id="images">
                            <div><input type="file" name="image" accept="image/*" required></div>
                        </div>
                        <button type="button" onclick="ajouterImage()"> Ajouter image</button><br><br>

                        </div>
                        <button type="submit" name="Enreg">Enregistrer</button>
                    </form>
            
                
        
    </div>
   


    <script src="../Publics/JavaScript/script.js"></script>
</body>
</html>
