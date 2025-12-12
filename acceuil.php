<?php
// créer une session pour sauvegarder temporairement le titre de l'utilisateur courant (admin ou user)
session_start(); // les droits de l'utilisateur seront en fonction de la variable role stoché dans la session

require_once('actions/connexion.php'); //importe et execute le fichier connexion.php 
                               //contenant les identifiants de connexion à la base de donnée 
$connexion=0; //initialisation d'une variable pour indique la connexion ou nom d'un utilisateur (0 : non ; 1 : oui )

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // Si le formulaire est soumis 
    if($_POST['role'] == 'admin'){
        header('Location: password.php'); // //redirige vers le panneau de mot de passe
        exit;
    }
    if ($_POST['role'] == 'user') {
        $_SESSION['role'] = $_POST['role'];
        $_SESSION['connexion']=1;
    }
}
if (!empty($_SESSION['connexion'])) {
    $connexion = $_SESSION['connexion'];
}

?> 

<!----------------------------------- Partie html ------------------------------------------->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\acceuil.css">
    <title>Document</title>
</head>
<body>
    <header>
        <figure>
            <img src="images\LogoMA.png"  alt="logo" width="150px">
        </figure>
        <nav>
            <ul>
                <?php if ($connexion==1): ?>
                    <li><a href="affichage-smartphones.php">Voir</a></li>
                    <li><a href="lister-smartphones.php">Registre</a></li>
                    <?php if ($_SESSION['role']=='admin'): ?>
                        <li><a href="form-ajouter-smartphone.php">Ajouter</a></li> <!---l'ajout d'un utilisateur est une action réservé à l'administrateur--->
                    <?php endif ; ?>
                    <li><a href="actions/deconnexion.php">Deconnexion</a></li>
                <?php endif ; ?>
            </ul>            
        </nav>
    </header>
        <h1>Bienvenue sur notre gestionnaire de smartphones !</h1>
        <?php if ($connexion!=1): ?>
            <form action="acceuil.php" method="post"> <!--  post pour protéger l'information -->
                <h3>Connexion</h3>
                <div class="radio_groupe">
                    <div>
                        <input id="role1" type="radio" name="role" value="admin" required>                
                        <label for="role1">Admin</label>                    
                    </div><br>
                    <div>
                        <input id="role2" type="radio" name="role" value="user" required>
                        <label for="role2">User</label>
                    </div>
                        
                </div> </br>
                <div>
                    <input type="submit" name="submit" id="submit" value="Enregistrer">
                </div>
            </form> 
        <?php else : ?>
            <div id="panneau">
                <p>Vous êtes connecté en mode <?= $_SESSION['role'] ?> ! </p>
                <div><a id="end" href="actions/deconnexion.php">Deconnexion</a></div>
            </div>
        <?php endif ; ?>

        <img src="images\img6.png" id="pub"> 
        <footer>
            &copy; 2025
        </footer>
</body>
</html>



