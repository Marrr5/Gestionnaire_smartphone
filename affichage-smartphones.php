<?php
require_once('actions/connexion.php');
echo "<script>alert('Connexion reussie a la base gestion_smartphones !')</script>";
session_start();

$sql = 'SELECT id, nom, photo, prix FROM telephones';
$liste_brute = mysqli_query($cnx, $sql) or die('<br>Erreur lors de la sélection : ' . mysqli_error($cnx));
$liste_telephones = mysqli_fetch_all($liste_brute, MYSQLI_ASSOC);
?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Smartphones</title>
    <link rel="stylesheet" href="css/all-smartphones.css">
</head>
<body>
    <header>
        <figure>
            <img src="images/LogoMA.png" alt="logo" width="150px">
        </figure>
        <nav>
            <ul>
                <li><a href="acceuil.php">Acceuil</a></li>
                <li><a href="lister-smartphones.php">Registre</a></li>
                <?php if ($_SESSION['role']=='admin'): ?>
                    <li><a href="form-ajouter-smartphone.php">Ajouter</a></li>
                <?php endif ; ?>   
            </ul>
        </nav>
    </header>

    <h1>Gestionnaire de smartphone</h1>

    <div class="produit-container">
        <?php foreach ($liste_telephones as $index => $telephone): ?>
            <div class="produit-card">
                <img src="actions/recuperer-photo.php?id=<?php echo $telephone['id'] ?>" alt="photo">
                <h2><?php echo $telephone['nom'] ?></h2>
                <p class="prix"><?php echo $telephone['prix']; ?> FCFA</p>
                <div class="actions">
                    <a href="detailler-smartphone.php?id=<?php echo $telephone['id'] ?>"><button>Details</button></a>
                    <?php if ($_SESSION['role']=='admin'): ?>
                        <a href="form-modifier-smartphone.php?id=<?php echo $telephone['id'] ?>"><button>Modifier</button></a>
                        <a href="actions/supprimer.php?id=<?php echo $telephone['id'] ?>"><button>Supprimer</button></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <footer>
        &copy; 2025
    </footer>  
</body>
</html>
