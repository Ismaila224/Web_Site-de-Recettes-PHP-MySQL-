<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../Publics/Style/style.css">
    <title>Document</title>
</head>
<body>
    <div class="conteneur">
    
    <input type="checkbox" id="flip">
    <div class="cover">
        <div class="photo">
            <img src="../Publics/Photo/mangue.jpeg" alt="">
            <div class="text">
                <span class="text-1"></span>
            </div>
        </div>
    </div>

        <div class="form">
            <div class="formC">
            <form method="post" action="../Controller/traitement.php" class="connexion">
            <div class="titre">Connexion</div>
            <div class="input-boxes">
                <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nom" placeholder="Enter votre nom" required>
                </div>
                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="passw" placeholder="Enter votre password" required>
                </div>
                <div class="text"><a href="">Mot de pass oublié</a></div>
                <div class="button input-box">
                    <input type="submit" name="connecter">
                </div>
                <div class="text">J'ai pas de compte <label for="flip">Inscrivez vous</label></div>
            </div>
             </form>
            <form method="post" action="../Controller/traitement.php" class="inscription" enctype="multipart/form-data">
            <div class="titre">Inscription</div>
            <div class="input-boxes">
            <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nom" placeholder="Enter votre nom" required>
                </div>
                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter votre password" required>
                </div>
                <div class="input-box">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Etrer votre email" required>
                </div>
                <div class="input-box">
                    <i class="fas fa-envelope"></i>
                    <input type="text" name="bio" placeholder="Etrer votre bio" required>
                </div>
                <div class="input-box">
                    <i class="fas fa-envelope"></i>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <div class="button input-box" >
                    <input type="submit" name="ajouter" class="button" style="margin-top: -10px;">
                </div>
                <div class="text">J'ai un compte <label for="flip">Connectez vous</label></div>
            </div>
        </form>
            </div>
        </div>
    </div>
</body>
</html>