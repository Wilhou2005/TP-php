<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('Model/pdo.php');

$reqEtudiants = $pdo->query("SELECT * FROM etudiants");
$etudiants = $reqEtudiants->fetchAll();

$reqClasses = $pdo->query("SELECT * FROM classes");
$classes = $reqClasses->fetchAll();

$reqProfs = $pdo->query("SELECT * FROM professeurs");
$professeurs = $reqProfs->fetchAll();

$reqDetails = $pdo->query("
    SELECT professeurs.prenom, professeurs.nom,
           matiere.lib, classes.libelle
    FROM professeurs
    JOIN matiere ON professeurs.id_matiere = matiere.id
    JOIN classes ON professeurs.id_classe = classes.id
");
$details = $reqDetails->fetchAll();

$reqClassesForm = $pdo->query("SELECT * FROM classes");
$classesForm = $reqClassesForm->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP9</title>
</head>
<body>

<h1>TP9</h1>

<h2>Etudiants</h2>
<table border="1">
<tr>
    <th>ID</th>
    <th>Prénom</th>
    <th>Nom</th>
    <th>Actions</th>
</tr>
<?php foreach ($etudiants as $e): ?>
<tr>
    <td><?= $e['id'] ?></td>
    <td><?= $e['prenom'] ?></td>
    <td><?= $e['nom'] ?></td>
    <td>
        <a href="Views/modif_etudiant.php?id=<?= $e['id'] ?>">Modifier</a>
        <a href="Views/suppression_etudiant.php?id=<?= $e['id'] ?>">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h2>Classes</h2>
<ul>
<?php foreach ($classes as $c): ?>
    <li><?= $c['libelle'] ?></li>
<?php endforeach; ?>
</ul>

<h2>Professeurs</h2>
<ul>
<?php foreach ($professeurs as $p): ?>
    <li><?= $p['prenom'] ?> <?= $p['nom'] ?></li>
<?php endforeach; ?>
</ul>

<h2>Détails profs</h2>
<table border="1">
<tr>
    <th>Prénom</th>
    <th>Nom</th>
    <th>Matière</th>
    <th>Classe</th>
</tr>
<?php foreach ($details as $d): ?>
<tr>
    <td><?= $d['prenom'] ?></td>
    <td><?= $d['nom'] ?></td>
    <td><?= $d['lib'] ?></td>
    <td><?= $d['libelle'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>Ajouter matière</h2>
<form action="Views/nouvelle_matiere.php" method="POST">
    <input type="text" name="libelle" placeholder="matiere">
    <input type="submit" value="ok">
</form>

<h2>Ajouter étudiant</h2>
<form action="Views/nouvel_etudiant.php" method="POST">
    <input type="text" name="prenom" placeholder="prenom">
    <input type="text" name="nom" placeholder="nom">
    
    <select name="classe_id">
        <?php foreach ($classesForm as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['libelle'] ?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="ok">
</form>

</body>
</html>