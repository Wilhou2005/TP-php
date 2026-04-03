<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = intval($_GET['id']);

$req = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
$req->execute([$id]);

header('Location: ../index.php');
exit;