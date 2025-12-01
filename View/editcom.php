<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Publics/Style/styleA.css">
    <link rel="stylesheet" href="../Publics/Style/stylearticle.css">
</head>
<body>
    <div class="corp">
        <a href="liste.php" class="SortirL">Sortir</a>
        <?php  
            require_once("../Model/bd.php");
            $ids = $_GET['idc'];
            $comments = getcomtByID($ids);
        ?>
        <div class="princpale">
            <div class="form" id="formL"> 
                <form method="post" action="../Controller/traitement.php">
                    <div>
                        <label for="">Commentaire</label>
                        <input type="text" class="nom" id="modifC" name="modifC" value="<?php echo isset($comments['content']); ?>" required>
                        <input type="hidden" name="idC" value="<?php echo $ids; ?>">
                    </div>
                    <div>
                        <p>  </p>
                        <button id="Enregistrer"  name="ModifC">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
   


    <script src="script.js"></script>
</body>
</html>
