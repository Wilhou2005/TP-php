<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('../Model/pdo.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = intval($_POST['id']);
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $classe_id = intval($_POST['classe_id']);

    if ($prenom != "" && $nom != "") {
        $req = $pdo->prepare("UPDATE etudiants SET prenom = ?, nom = ?, classe_id = ? WHERE id = ?");
        $req->execute([$prenom, $nom, $classe_id, $id]);

        header('Location: ../index.php');
        exit;
    }
}

if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = intval($_GET['id']);

$req = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$req->execute([$id]);
$etudiant = $req->fetch();

if (!$etudiant) {
    header('Location: ../index.php');
    exit;
}

$reqClasses = $pdo->query("SELECT * FROM classes");
$classes = $reqClasses->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier</title>
</head>
<body>

<h1>Modifier</h1>

<form method="POST">
<input type="hidden" name="id" value="<?= $etudiant['id'] ?>">

<input type="text" name="prenom" value="<?= $etudiant['prenom'] ?>">
<input type="text" name="nom" value="<?= $etudiant['nom'] ?>">

<select name="classe_id">
<?php foreach ($classes as $c): ?>
<option value="<?= $c['id'] ?>" <?= ($c['id'] == $etudiant['classe_id']) ? 'selected' : '' ?>>
<?= $c['libelle'] ?>
</option>
<?php endforeach; ?>
</select>

<input type="submit" value="Modifier">
</form>

<a href="../index.php">Retour</a>

</body>
</html>