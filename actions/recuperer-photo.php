<?php
require_once('connexion.php'); //importe le fichier connexion.php                                //contenant les identifiants de connexion à la base de donnée gestion_telephones
// récupère l'id passé dans l'URL
$id = $_GET['id']; 
//ecrire une requete pour séletionner uniquement les photos 
$sql = "SELECT photo FROM telephones WHERE id = $id";
//exécuter la requête
$liste_brute_photo = mysqli_query($cnx, $sql) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));
// Créer un tableau associatif pour receuillir les données 
$photos = mysqli_fetch_assoc($liste_brute_photo);
header("Content-Type: image/*"); // * car les entêtes peuvent être png, jpeg,..etc
echo $photos['photo'];
?>

