<?php 
//se connecter à la base de donnée
require_once('connexion.php');

//recupérer l'id du smartphone à modifier
$id_smartphone = $_GET['id'];

//Debugage
// echo '<pre>';
// print_r($_POST);  
// echo '</pre>';

//récupérer dans un tableau uniquement les champs et les valeurs qui ont été modifiés
foreach($_POST as $key => $value){
    if($key != 'id' && $key != 'couleurs' && $key != 'submit' && $value != null){
        $modification[] = " $key = '$value'";
    }
}
$modification_string = implode(',', $modification); //convertir en chaine de caractères le tableau $modification
// echo $modification_string;

//Ecrire la requete d'update SQL pour modifier les informations dans la table smartphones
$sql1 = "UPDATE telephones
        SET $modification_string
        WHERE id=".$id_smartphone;

//Exécuter la requete sql1
$modified1 = mysqli_query($cnx, $sql1) or die('<br>Erreur pour modifier '.mysqli_error($cnx));

// Gestion des couleurs
if (!empty($_POST['couleurs'])) {
    $id_couleurs = $_POST['couleurs']; // tableau des nouvelles couleurs (ex: [1, 3, 4])
    // 1. Suppression des anciennes couleurs associées à ce téléphone
    $sql_delete = "DELETE FROM telephone_couleurs WHERE telephone_id = $id_smartphone";
    $deleted = mysqli_query($cnx, $sql_delete) or die('<br>Erreur lors de la suppression des anciennes couleurs : ' . mysqli_error($cnx));
    // 2. Insertion des nouvelles couleurs
    $values_sql = [];
    foreach ($id_couleurs as $id_couleur) {
        $values_sql[] = "($id_smartphone, $id_couleur)";
    }
    $values = implode(',', $values_sql);
    $sql_insert = "INSERT INTO telephone_couleurs (telephone_id, couleur_id) VALUES $values";
    $modified2 = mysqli_query($cnx, $sql_insert) or die('<br>Erreur pour modifier les couleurs : ' . mysqli_error($cnx));
}
$message = "<br>Smartphone d'id $id_smartphone modifié avec succès !";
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
        <?php if(!empty($_SERVER['HTTP_REFERER'])): ?>
            <a href="<?php echo $_SERVER['HTTP_REFERER']; ?>">Retour</a>
        <?php else: ?>
            <a href="../affichage-smartphones.php">Retour</a>
        <?php endif; ?>       
    </div>
</body>
<style>
    body{
    background: url('../images/img17.png') no-repeat center center fixed;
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