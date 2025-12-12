<?php
session_start();
session_destroy(); // Supprime toutes les variables de session
header("Location: ../acceuil.php"); // Redirige vers l'accueil
exit();
?>
