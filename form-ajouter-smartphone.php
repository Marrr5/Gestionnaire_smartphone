<?php
require_once('actions/connexion.php'); // importe et execute le fichier connexion.php
                                        //contenant les identifiants de connexion à la base de donnée 
// Récupération des données pour la liste des marques
$sql0 = 'SELECT nom FROM marque';
$liste_brute0 = mysqli_query($cnx, $sql0) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));
$marques = mysqli_fetch_all($liste_brute0, MYSQLI_ASSOC);

// Récupération des données pour la liste des couleurs
$sql1 = 'SELECT id, nom FROM couleurs'; //ecriture de la requete
$liste_brute1 = mysqli_query($cnx, $sql1) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx)); //execution de la requete
//creer un tableau associatif pour les couleurs
$liste_couleurs= mysqli_fetch_all($liste_brute1, MYSQLI_ASSOC); 
?>

<!-- ---------------------------------------PARTIE HTML---------------------------------------------------->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Smartphone</title>
    <link rel="stylesheet" href="css/form-ajouter-smartphone.css">
</head>
<body>
    <header>
        <figure>
            <img src="images\LogoMA.png"  alt="logo" width="150px">
        </figure>
        <nav>
            <ul>
                <li><a href="acceuil.php">Acceuil</a></li>
                <li><a href="lister-smartphones.php">Lister</a></li>
            </ul>
        </nav>
    </header>
    <h1>Ajouter un smartphone</h1>

    <div class="info-message">
        Pour sélectionner plusieurs couleurs, maintenez la touche <strong>Ctrl</strong> en choisissant.
    </div>

    <form action="actions/ajouter.php?" method="post" enctype="multipart/form-data">
        <div>
            <label for="marque"><strong>Marque :</strong></label>
            <select id="marque" name="marque">
                <?php foreach ($marques as $marque): ?>
                    <option value="<?= $marque['nom']; ?>"><?= $marque['nom']; ?></option> 
                <?php endforeach; ?>
            </select>                   
        </div><br>     
        <div>
            <label for="nom"><strong>Nom :</strong></label>
            <input id="nom" type="text" name="nom" required>           
        </div><br>
        <div>
            <label for="prix"><strong>Prix (FCFA) :</strong></label>
            <input id="prix" type="number" name="prix" required>           
        </div><br> 
        <div><strong>Ram : </strong>
            <input id="ram1" type="radio" name="ram" value="8Go" required>        
            <label for="ram1">8Go</label>
            <input id="ram2" type="radio" name="ram" value="16Go" required>
            <label for="ram2">16Go</label>
        </div><br>
        <div><strong>Rom : </strong>
            <input id="rom1" type="radio" name="rom" value="128Go" required>           
            <label for="rom1">128Go</label></n>
            <input id="rom2" type="radio" name="rom" value="256Go" required>
            <label for="rom2">256Go</label>                
        </div><br>
        <div>
            <label for="ecran"><strong>Écran :</strong></label><br>
            <input type="text" name="ecran" id="ecran" placeholder='Ex: 6,67" AMOLED' rows="1" cols="15">
        </div><br>
        <div><strong>Couleurs : </strong>
            <select id="couleurs" name="couleurs[]" multiple size="2" required> <!-- l'argument multiple permet de selectionner plusieurs couleurs -->
                <?php foreach ($liste_couleurs as $color): ?>
                    <option value="<?= $color['id']; ?>"><?= $color['nom']; ?></option> 
                <?php endforeach; ?>
            </select>
        </div><br>
        <div>
            <label for="photo"><strong>Photo :</strong></label>
            <input id="photo" type="file" name="photo" accept="image/*">               
        </div><br>
        <div>
            <label for="description"><strong>Description :</strong></label><br>
            <textarea id="description" name="description" rows="4" cols="20"></textarea>
        </div><br>
        <div>
            <input type="submit" name="submit" value="Enregistrer">
        </div>  
    </form>

    <footer>
        &copy; 2025
    </footer>
</body>
</html>
