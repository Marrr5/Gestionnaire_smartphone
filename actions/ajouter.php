<?php
//Se connecter au serveur de donnees
require_once('connexion.php');

// Récupérer des données 
extract($_POST); //créer des variables avec les valeurs récupérées
$photo = mysqli_real_escape_string($cnx,file_get_contents($_FILES['photo']['tmp_name']));// extraire la variable photo
//Debuguage
// echo "$nom - $marque - $ram - $rom - $description- $prix -";
// print_r($couleurs);

//Ecrire la requete d'ajout SQL pour insérer le nom, la marque, la ram, la rom, l'ecran, la description et le prix du smartphone
$sql1 = "insert into telephones (id, nom, marque, ram, rom, ecran, description, photo, prix) values (null, '$nom', '$marque', '$ram', '$rom' , '$ecran','$description', '$photo', $prix)"; 

//Exécuter la requete sql1
$inserted1 = mysqli_query($cnx,$sql1) or die('<br>Erreur pour inserer '.mysqli_error($cnx));
$nouvel_id= mysqli_insert_id($cnx); //récupère l'id du smartphone inséré

//Créer des couples de valeurs à insérer dans la table telephone_couleurs
foreach ($couleurs as $id) {
    $values_sql[] = "($nouvel_id, $id)"; //range dans le tableau values_sql chaque ligne à ajouter dans la table modules_apprenants
}
$values = implode(',', $values_sql); //convertir en chaine de caractères le tableau $values_sql
//Debuguage
// echo '<br>'.$values;
//Ecrire la requete d'ajout SQL
$sql2 = "insert into telephone_couleurs values $values"; //requete d'insertion sql dans la table telephone_couleurs

$inserted2 = mysqli_query($cnx,$sql2) or die('<br>Erreur pour inserer '.mysqli_error($cnx));
$message = "Smartphone ajouté avec succès ! Id : $nouvel_id";
?>
















<!-------------------------------------------------------- PartieHTML----------------------------------------------------->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <p><?= $message ?></p>
        <img src="../images/img14.png" width="250px" ><br> <!----image de succès---------> 
        <a href="../affichage-smartphones.php">Retour</a>
    </div>
</body>
<style>
    body{
    background: url('../images/img16.png') no-repeat center center fixed;
    background-size: contain;
    background-color: #fff7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: bold;
    font-size: 19px;
    display: flex;
    flex-direction: column;
    margin-top: 20vw;
    align-items: center;
    text-align: center;
    min-height: 100vh;
}
div{
    position: fixed;
}
/* Boutons */
a{
    background-color: rgb(37, 33, 33);
    border: none;
    border-radius: 20px;
    padding: 6px 14px;
    color: white;
    font-weight: bold;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    text-decoration: none;
}
a:hover{
    background-color: #f4719a; 
    box-shadow: 0 2px 6px rgba(32, 31, 31, 0.4);
}
</style>
</html>
