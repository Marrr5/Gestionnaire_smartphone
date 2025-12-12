<?php
require_once('connexion.php');
session_start();
// Inititialisation
$triPar = '';
$valeurTri = '';
$sql = "SELECT * FROM telephones";
//Récupération de l'option de tri dans l'url et separation champs-valeur 
//( car au niveau des optgroup dans le formulaire, on a envoyé une seule valeur qui contient à la fois le nom du champ et la valeur à rechercher)
$tri_option = $_GET['tri_par'];
$prefixes = ['marque_', 'couleur_', 'nom_'];
foreach ($prefixes as $prefix) {
    if (strpos($tri_option, $prefix) === 0) {
        $triPar = rtrim($prefix, '_'); // enlève le _ final
        $valeurTri = substr($tri_option, strlen($prefix));
        break;
    }
}
if (!empty($triPar)) {
    if ($triPar === 'marque' && !empty($valeurTri)) {
        $sql .= " WHERE telephones.marque = '" .$valeurTri. "'"; 
    } elseif ($triPar === 'couleur' && !empty($valeurTri)) {
            $sql = "SELECT telephones.* 
            FROM telephones
            JOIN telephone_couleurs ON telephones.id = telephone_couleurs.telephone_id
            JOIN couleurs ON telephone_couleurs.couleur_id = couleurs.id
            WHERE telephone_couleurs.couleur_id = $valeurTri";
    } elseif ($triPar === 'nom') {
        if ($valeurTri === 'ascendant') {
            $sql .= " ORDER BY telephones.nom ASC";
        } elseif ($valeurTri === 'descendant') {
            $sql .= " ORDER BY telephones.nom DESC";
        } else {
            $sql .= " ORDER BY telephones.nom";
        }
    } else {
        $sql .= " ORDER BY telephones.nom";
    }
}

// Exécution
$resultat = mysqli_query($cnx, $sql) or die('<br>Erreur : '.mysqli_error($cnx));
$liste_filtree = mysqli_fetch_all($resultat, MYSQLI_ASSOC);

// Stockage en session
$_SESSION['liste_telephones'] = $liste_filtree;
$_SESSION['tri_actif'] = 1;
header("Location: ../lister-smartphones.php");
exit();
?>