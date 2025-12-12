<?php
require_once('actions/connexion.php'); // importe le fichier connexion.php 
session_start();
// Récupération des données de la table des marques
$sql1 = 'SELECT nom FROM marque';
$liste_brute1 = mysqli_query($cnx, $sql1) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));
$marques = mysqli_fetch_all($liste_brute1, MYSQLI_ASSOC);

// Récupération des données de la table des couleurs
$sql2 = 'SELECT id, nom FROM couleurs';
$liste_brute2 = mysqli_query($cnx, $sql2) or die('<>Erreur lors de la sélection : ' . mysqli_error($cnx));
$liste_couleurs = mysqli_fetch_all($liste_brute2, MYSQLI_ASSOC);

$id_smartphone = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/form-modifier-smartphone.css">
    <title>Modifier Smartphone</title>
</head>
<body>
    <header>
        <figure>
            <img src="images\LogoMA.png"  alt="logo" width="150px">
        </figure>
        <nav>
            <ul>
                <?php if ($_SESSION['connexion']==1): ?>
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
    <h1>MODIFIER LES INFORMATIONS DU SMARTPHONE D'ID <?=$id_smartphone?></h1>
    <form action="actions/modifier.php?id=<?=$id_smartphone?>" method="post">       
        <div>
            <label for="nom">Nom :</label>
            <input id="nom" type="text" name="nom">           
        </div>
        
        <div>
            <label for="marque">Marque :</label>
            <select id="marque" name="marque">
                <?php foreach ($marques as $marque): ?>
                    <option value="<?= $marque['nom']; ?>"><?= $marque['nom']; ?></option> 
                <?php endforeach; ?>
            </select>                   
        </div>

        <div>
            <label for="prix">Prix (FCFA) :</label>
            <input id="prix" type="number" name="prix">           
        </div>

        <div>
            <strong>RAM :</strong>
            <p>    
                <input id="ram1" type="radio" name="ram" value="8Go">
                <label for="ram1">8Go</label>
                <input id="ram2" type="radio" name="ram" value="16Go">
                <label for="ram2">16Go</label>                
            </p>
        </div>

        <div>
            <strong>ROM :</strong>
            <p>
                <input id="rom1" type="radio" name="rom" value="128Go">
                <label for="rom1">128Go</label>
                <input id="rom2" type="radio" name="rom" value="256Go">
                <label for="rom2">256Go</label>                
            </p>
        </div>

        <div>
            <label for="ecran">Écran :</label>
            <input id="ecran" type="text" name="ecran">
        </div>

        <div>
            <label for="couleurs">Couleurs :</label>
            <select id="couleurs" name="couleurs[]" multiple size="3">
                <?php foreach ($liste_couleurs as $couleur): ?>
                    <option value="<?= $couleur['id']; ?>"><?= $couleur['nom']; ?></option>
                <?php endforeach; ?>
            </select>               
        </div>

        <div>
            <label for="photo">Photo :</label>
            <input id="photo" type="file" name="photo">               
        </div>

        <div>
            <label for="description">Description :</label>
            <textarea name="description" id="description"></textarea>
        </div>

        <div>
            <input type="submit" name="submit" value="Modifier">
        </div>  
    </form>

    <a href="lister-smartphones.php">Retourner à la liste des smartphones</a>
    <footer>
        &copy; 2025
    </footer>
</body>
</html>
