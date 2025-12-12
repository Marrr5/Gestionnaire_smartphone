<?php
session_start(); // démarrer la session
require_once('actions/connexion.php');

// Mot de passe attendu
$motDePasseCorrect = "admin123";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $motDePasseSaisi = $_POST['password'];

    if ($motDePasseSaisi == $motDePasseCorrect) {
        $_SESSION['role'] = 'admin'; 
        $_SESSION['connexion']=1;
        // Redirection vers acceuil.php
        header("Location: acceuil.php");
        exit;
    } else {
        echo '<script>alert("Mot de passe incorrect !")</script>';
    }
}
?>

<!-------------------------html-------------------->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\password.css">
    <title>Connexion</title>
</head>
<body>
    <h1>Authentification</h1>

    <div class="main-content">
        <div class="video-box" >
            <video src="images/phone_pub.mp4" autoplay muted loop playsinline></video>
        </div>
        <div class="container" id="container">
            <form action="password.php" method="post">    
            <!-- Chibi -->
                <img src="images/chasourire_chibi.png" class="chibi" alt="chibi">

                <!-- Champ de mot de passe -->
                <div>
                    <input type="password" id="password" name="password" placeholder="Mot de passe">
                </div>

                <button>Valider</button>

                <!-- NB pour que vous indiquer le mot de passe (juste pour le projet, normalement on ne doit pas faire) -->
                <div class="nb">
                    NB : Le mot de passe est <strong>admin123</strong>
                </div>
            </form>
        </div>
    </div>

    <a href="acceuil.php">Retour</a>
    <footer>
        &copy; 2025
    </footer>
</body>
</html>
