<?php
// Se connecter au serveur de données
require_once('connexion.php');
// Récupérer l'id depuis l'URL
$id = $_GET['id'];

// Supprimer le smartphone
$sql2 = "DELETE FROM telephones WHERE id = $id";
mysqli_query($cnx, $sql2) or die('Erreur suppression smartphone : ' . mysqli_error($cnx));
$message="Smartphone supprimé avec succès !";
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
        <br>
        <a href="../affichage-smartphones.php">Retour</a>    
    </div>
</body>
<style>
    body{
    background: url('../images/img15.png') no-repeat center center fixed;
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