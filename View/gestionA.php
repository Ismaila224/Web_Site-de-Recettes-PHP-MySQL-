<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Publics/Style/stylearticle.css">
    <link rel="stylesheet" href="../Publics/Style/styleA.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

</head>
<body>
    <a href="liste.php" class='btn btn-sm btn-warning' id="sortir">Sortir</a>
        <div class="container">
    <div class="row">
        <div class="col-md-10">
            <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Commentaire</th>
      <th scope="col">ID_useur</th>
      <th scope="col" width="25%">Actions</th>

    </tr>
  </thead>
  <tbody>
    <?php  
    session_start();
    $userID = $_SESSION['user_id'];
        require_once("../Model/bd.php");
        $recettes = getAllRecette();
        foreach ($recettes as $recette): ?>
    <?php if($recette['user_id']==$userID){ ?>
     
     <tr>
      <th scope="row"><?php echo $recette['id'] ?></th>
      <td><?php echo $recette['title'] ?></td>
      <td><?php echo $recette['user_id'] ?></td>
      <td>
        <?php echo "<a href='../Controller/traitement.php?idR=' class='btn btn-sm btn-danger'>del</a>"; ?>
        <?php echo "<a href='editcom.php?idR=idc= class='btn btn-sm btn-warning'>edit</a>"; ?>
        </td>
      
    </tr>
    <?php } ?>
    <?php endforeach; ?>
   
  
  </tbody>
</table>
        </div>
    </div>
</div>
   
</body>
</html>