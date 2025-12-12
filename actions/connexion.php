<?php
//Definition des parametres de connexion
define('SERVER','sql100.infinityfree.com');
define('USER','if0_39907043');
define('PASS','9NpVaclK5z');
define('DBNAME',"if0_39907043_phone");
//Tentative de connexion aux données
$cnx = mysqli_connect(SERVER,USER,PASS,DBNAME) OR die(mysqli_connect_error());
?>