<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $libelle = trim($_POST['libelle']);

    if ($libelle != "") {
        $req = $pdo->prepare("INSERT INTO matiere (lib) VALUES (?)");
        $req->execute([$libelle]);

        header('Location: ../index.php');
        exit;
    }
}

header('Location: ../index.php');
exit;