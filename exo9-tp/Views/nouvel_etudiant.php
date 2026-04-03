<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $classe_id = intval($_POST['classe_id']);

    if ($prenom != "" && $nom != "") {

        $req = $pdo->prepare("INSERT INTO etudiants (prenom, nom, classe_id) VALUES (?, ?, ?)");
        $req->execute([$prenom, $nom, $classe_id]);

        header('Location: ../index.php');
        exit;
    }
}

header('Location: ../index.php');
exit;