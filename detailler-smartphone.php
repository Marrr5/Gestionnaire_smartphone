
<?php
// ouvrir la session pour acceder à la nature de l'utilisateur (role)
session_start(); // les droits de l'utilisateur seront en fonction de la variable role stoché dans la session
// se connecter à la base de données
require_once('actions/connexion.php');
//récupérer l'id de l'apprenant
$id_phone = $_GET['id'];
// écrire la requete SQL qui extrait le nom, la marque, la ram, la rom, la description et le prix
$sql1 ='SELECT nom, marque, ram, rom, prix, ecran, description
FROM telephones
WHERE id ='.$id_phone;

// écrire la requete SQL qui extrait les couleurs disponibles pour le téléphone ciblé
$sql2 = 'SELECT couleur_id, couleurs.nom
FROM telephone_couleurs
JOIN telephones ON telephone_couleurs.telephone_id = telephones.id
JOIN couleurs ON telephone_couleurs.couleur_id = couleurs.id
WHERE telephone_couleurs.telephone_id ='.$id_phone;

// exécuter les requetes 
$liste_brute1 = mysqli_query($cnx, $sql1) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));
$liste_brute2 = mysqli_query($cnx, $sql2) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));

//creer un tableau associatif pour recueuillir les données relatives au téléphone ciblé
$telephone = mysqli_fetch_assoc($liste_brute1);
extract($telephone);
//creer un tableau associatif pour les couleurs disponibles pour le téléphone
$liste_couleurs= mysqli_fetch_all($liste_brute2, MYSQLI_ASSOC); 

?>



<!------------------------------------- Partie html------------------------------------------->
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="css\detailler-smartphone.css">
    </head>
    <body>
    <header>
        <figure>
            <img src="images\LogoMA.png"  alt="logo">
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
        <h1>Informations sur le smartphone d'id <?php echo $id_phone ?></h1> 
        <div class="main-content">
            <div>
                <img src="actions\recuperer-photo.php?id=<?php echo $id_phone ?>" alt="photo">
            </div><ul>             
            <div class="presentation">
                <li>Marque: <?php echo $marque  ?></li>
                <li>Nom: <?php echo $nom  ?></li>                
                <li>Ram : <?php echo $ram ?></li>
                <li>Rom : <?php echo $rom ?></li>  
                <li>Ecran : <?php echo $ecran ?></li>           
                <li>Prix : 
                    <?php echo $prix;?>
                </li>
                <li>Description: 
                    <?php echo $description ?>
                </li>
                <li>Liste des couleurs disponibles :
                    <ol>
                        <?php foreach ($liste_couleurs as $color): ?> 
                                <li> 
                                    <?php echo $color['nom'];?>
                                </li>                                            
                        <?php endforeach; ?>                   
                    </ol>
                </li>
                <?php if ($_SESSION['role']=='admin'): ?>
                    <a href="form-modifier-smartphone.php?id=<?php echo $id_phone ?>"><button>Modifier</button></a><br>
                <?php endif ; ?>                
            </div>
        </ul>
</div>             
        <a href="lister-smartphones.php">Retourner à la liste des smartphones</a>
        <footer>
            &copy; 2025
        </footer>
    </body>
</html>         