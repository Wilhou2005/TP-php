<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('Model/pdo.php');

$etudiants = $pdo->query("SELECT etudiants.*, classes.libelle AS classe_nom FROM etudiants LEFT JOIN classes ON etudiants.classe_id = classes.id")->fetchAll();
$classes = $pdo->query("SELECT * FROM classes")->fetchAll();

$professeurs = $pdo->query("
SELECT professeurs.*, matiere.lib AS matiere_nom, classes.libelle AS classe_nom
FROM professeurs
JOIN matiere ON professeurs.id_matiere = matiere.id
JOIN classes ON professeurs.id_classe = classes.id
")->fetchAll();

$matieres = $pdo->query("SELECT * FROM matiere")->fetchAll();

$isLogged = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TP10</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<nav class="bg-white border-b px-4 py-3">
<div class="max-w-screen-xl mx-auto flex justify-between items-center">
<h1 class="text-xl font-bold text-blue-700">Junia - TP10</h1>

<div class="flex gap-3 items-center">
<?php if ($isLogged): ?>
<span class="text-sm"><?= $_SESSION['user_email'] ?></span>
<a href="Views/admin.php" class="bg-blue-700 text-white px-4 py-2 rounded">Admin</a>
<a href="Views/logout.php" class="bg-red-600 text-white px-4 py-2 rounded">Déconnexion</a>
<?php else: ?>
<a href="Views/login.php" class="bg-blue-700 text-white px-4 py-2 rounded">Connexion</a>
<?php endif; ?>
</div>
</div>
</nav>

<div class="max-w-screen-xl mx-auto p-6">

<?php if (isset($_SESSION['flash'])): ?>
<div class="p-4 mb-4 bg-green-100">
<?= $_SESSION['flash'] ?>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<h2 class="text-2xl font-bold mb-4 mt-6">Étudiants</h2>
<div class="overflow-x-auto shadow mb-10">
<table class="w-full text-sm text-left">
<thead class="bg-gray-100">
<tr>
<th class="px-6 py-3">ID</th>
<th class="px-6 py-3">Prénom</th>
<th class="px-6 py-3">Nom</th>
<th class="px-6 py-3">Classe</th>
</tr>
</thead>
<tbody>
<?php foreach ($etudiants as $e): ?>
<tr class="border-b">
<td class="px-6 py-3"><?= $e['id'] ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($e['prenom']) ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($e['nom']) ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($e['classe_nom']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<h2 class="text-2xl font-bold mb-4">Classes</h2>
<div class="overflow-x-auto shadow mb-10">
<table class="w-full text-sm text-left">
<thead class="bg-gray-100">
<tr>
<th class="px-6 py-3">ID</th>
<th class="px-6 py-3">Libellé</th>
</tr>
</thead>
<tbody>
<?php foreach ($classes as $c): ?>
<tr class="border-b">
<td class="px-6 py-3"><?= $c['id'] ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($c['libelle']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<h2 class="text-2xl font-bold mb-4">Professeurs</h2>
<div class="overflow-x-auto shadow mb-10">
<table class="w-full text-sm text-left">
<thead class="bg-gray-100">
<tr>
<th class="px-6 py-3">ID</th>
<th class="px-6 py-3">Prénom</th>
<th class="px-6 py-3">Nom</th>
<th class="px-6 py-3">Matière</th>
<th class="px-6 py-3">Classe</th>
</tr>
</thead>
<tbody>
<?php foreach ($professeurs as $p): ?>
<tr class="border-b">
<td class="px-6 py-3"><?= $p['id'] ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($p['prenom']) ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($p['nom']) ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($p['matiere_nom']) ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($p['classe_nom']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<h2 class="text-2xl font-bold mb-4">Matières</h2>
<div class="overflow-x-auto shadow mb-10">
<table class="w-full text-sm text-left">
<thead class="bg-gray-100">
<tr>
<th class="px-6 py-3">ID</th>
<th class="px-6 py-3">Libellé</th>
</tr>
</thead>
<tbody>
<?php foreach ($matieres as $m): ?>
<tr class="border-b">
<td class="px-6 py-3"><?= $m['id'] ?></td>
<td class="px-6 py-3"><?= htmlspecialchars($m['lib']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>

</body>
</html>