<?php
//importe et execute le fichier connexion.php contenant les identifiants de connexion à la base de donnée 
require_once('actions/connexion.php');

// ouvrir la session pour acceder à la nature de l'utilisateur (role)
session_start(); // les droits de l'utilisateur seront en fonction de la variable role stoché dans la session

echo "<script>alert('Connexion reussie a la base gestion_smartphones !')</script>";
//ecrire la requete 
$sql = 'SELECT id, nom, photo, prix FROM telephones';
//exécuter la requête 
$liste_brute = mysqli_query($cnx, $sql) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));
// Créer un tableau associatif pour receuillir les données
$liste_telephones = mysqli_fetch_all($liste_brute, MYSQLI_ASSOC);

// Récupérer les marques et couleurs distinctes pour les menus déroulants de l'option de Tri
$sql_marques = "SELECT nom FROM marque";
$resultat_marques = mysqli_query($cnx, $sql_marques) or die('<br>Erreur marques: ' . mysqli_error($cnx));
$marques = mysqli_fetch_all($resultat_marques, MYSQLI_ASSOC);

$sql_couleurs = "SELECT  nom, id FROM couleurs";
$resultat_couleurs = mysqli_query($cnx, $sql_couleurs) or die('<br>Erreur lors de la récupération des couleurs : ' . mysqli_error($cnx));
$couleurs = mysqli_fetch_all($resultat_couleurs, MYSQLI_ASSOC);
?> 












<!----------------------Rechercher un nom entré dans la barre de recherche ------------------>
<?php 
$searched = "null";
$trouve=0;
extract($_GET);
foreach ($liste_telephones as $telephone){
    if(stripos(strtolower(trim($telephone['nom'])), strtolower(trim($searched))) !== false) {// compare en ignorant la casse
        $trouve=1;
        $id_searched=$telephone['id'];
        break;
    }
}
?>
<!-----------------------------Si il y a tri --------------->
<?php 
// Vérification des données de tri
$tri_actif=0;
if(!empty($_SESSION['tri_actif'])){
$tri_actif = $_SESSION['tri_actif'];    
}
?>







<!----------------------------------- Partie html ------------------------------------------->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\lister-smartphones.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"> <!---pour les icones--->
    <title>Document</title>
</head>
<body>
    <header>
        <figure>
            <img src="images\LogoMA.png"  alt="logo" width="150px">
        </figure>
        <nav>
            <ul>
                <li><a href="acceuil.php">Acceuil</a></li>
                <?php if ($_SESSION['role']=='admin'): ?>
                    <li><a href="form-ajouter-smartphone.php">Ajouter</a></li> <!---l'ajout d'un utilisateur est une action réservé à l'administrateur--->    
                <?php endif ; ?>  
                <li><a href="actions/deconnexion.php">Deconnexion</a></li>  
            </ul>
        </nav>
    </header>
    <form action="lister-smartphones.php" method="get">
        <div id="barre_recherche"> <!-----barre de recherche----------->     <!--Notre ajout au projet-->
            <label for="search"><i class="bi bi-search icone"> Search </i></label>
            <input type="text" id="search" name="searched">
            <input type="submit" id="submit" value="Entrer">
        </div>
    </form>
    <form action="actions/trier.php" method="get" id="form-tri"> <!----Option de Tri--------->   <!--Notre ajout au projet-->
        <div id="tri">Trier par : 
            <select name="tri_par" id="tri_par">
                <option value=""> Choisir </option>
                <optgroup label="Marque"> <!---sous-menu dans le select----->
                    <?php foreach ($marques as $marque): ?>
                        <option value="marque_<?= $marque['nom'] ?>">
                            <?= $marque['nom'] ?>
                        </option>
                    <?php endforeach; ?>
                </optgroup>
                <optgroup label="Couleur">
                    <?php foreach ($couleurs as $couleur): ?>
                        <option value="couleur_<?= $couleur['id'] ?>">
                            <?= $couleur['nom'] ?>
                        </option>
                    <?php endforeach; ?>
                </optgroup>               
                <option value="nom_ascendant"><strong>Nom (A-Z)</strong></option>
                <option value="nom_descendant"><strong>Nom (Z-A)</strong></option>
            </select>
        </div> 
        <input type="submit" id="submit" value="Entrer">
    </form>   
        <h1>REGISTRE</h1>    
    <table>
        <caption>Liste des smartphones enregistrés</caption>
        <tr id="first">
            <th>NOM</th>
            <th>PHOTO</th>
            <th>PRIX</th>
            <th colspan="3">Actions</th>            
        </tr>
        <?php // Récupération de la liste triée si il y a de tri effectué
            if($tri_actif==1){
            $liste_telephones = $_SESSION['liste_telephones'];}
        ?>
        <?php foreach ($liste_telephones as $telephone): ?>
            <?php if(($trouve==0)||($trouve==1 && $telephone['id']==$id_searched)): ?> <!--si il y a de recherche ($trouve=1) 
                ça filtre, sinon ($trouve=0) ça affiche tout -->
                <tr>
                    <td><strong><?php echo $telephone['nom'] ?></strong></td>
                    <td><img src="actions/recuperer-photo.php?id=<?php echo $telephone['id'] ?>" alt="photo" width="80px"></td>
                    <td><?php echo $telephone['prix']; ?> fcfa</td>
                    
                    <td><a href="detailler-smartphone.php?id=<?php echo $telephone['id'] ?>"><button>Details</button></a></td>
                    <?php if ($_SESSION['role']=='admin'): ?>
                        <td><a href="form-modifier-smartphone.php?id=<?php echo $telephone['id'] ?>"><button>Modifier</button></a></td>
                        <td><a href="actions/supprimer.php?id=<?php echo $telephone['id'] ?>"><button>Supprimer</button></a></td>
                    <?php endif ; ?>                
                </tr>
            <?php endif ; ?>
        <?php endforeach; ?>
    </table> 
    <footer>
        &copy; 2025
    </footer>  
</body>
</html>



