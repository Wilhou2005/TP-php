<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require('../Model/pdo.php');

$msg = '';
$color = 'green';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    try {

        if ($action == 'add_etudiant') {
            $prenom = trim($_POST['prenom']);
            $nom = trim($_POST['nom']);
            $classe = (int)$_POST['classe_id'];

            $pdo->query("INSERT INTO etudiants (prenom, nom, classe_id) VALUES ('$prenom', '$nom', $classe)");
            $msg = "Étudiant ajouté";
        }

        if ($action == 'edit_etudiant') {
            $id = (int)$_POST['id'];
            $prenom = trim($_POST['prenom']);
            $nom = trim($_POST['nom']);
            $classe = (int)$_POST['classe_id'];

            $pdo->query("UPDATE etudiants SET prenom='$prenom', nom='$nom', classe_id=$classe WHERE id=$id");
            $msg = "Étudiant modifié";
        }

        if ($action == 'delete_etudiant') {
            $id = (int)$_POST['id'];
            $pdo->query("DELETE FROM etudiants WHERE id=$id");
            $msg = "Étudiant supprimé";
        }

        if ($action == 'add_classe') {
            $lib = trim($_POST['libelle']);
            $pdo->query("INSERT INTO classes (libelle) VALUES ('$lib')");
            $msg = "Classe ajoutée";
        }

        if ($action == 'edit_classe') {
            $id = (int)$_POST['id'];
            $lib = trim($_POST['libelle']);
            $pdo->query("UPDATE classes SET libelle='$lib' WHERE id=$id");
            $msg = "Classe modifiée";
        }

        if ($action == 'delete_classe') {
            $id = (int)$_POST['id'];
            $pdo->query("DELETE FROM classes WHERE id=$id");
            $msg = "Classe supprimée";
        }

        if ($action == 'add_matiere') {
            $lib = trim($_POST['lib']);
            $pdo->query("INSERT INTO matiere (lib) VALUES ('$lib')");
            $msg = "Matière ajoutée";
        }

        if ($action == 'edit_matiere') {
            $id = (int)$_POST['id'];
            $lib = trim($_POST['lib']);
            $pdo->query("UPDATE matiere SET lib='$lib' WHERE id=$id");
            $msg = "Matière modifiée";
        }

        if ($action == 'delete_matiere') {
            $id = (int)$_POST['id'];
            $pdo->query("DELETE FROM matiere WHERE id=$id");
            $msg = "Matière supprimée";
        }

        if ($action == 'add_professeur') {
            $prenom = trim($_POST['prenom']);
            $nom = trim($_POST['nom']);
            $matiere = (int)$_POST['id_matiere'];
            $classe = (int)$_POST['id_classe'];

            $pdo->query("INSERT INTO professeurs (prenom, nom, id_matiere, id_classe) VALUES ('$prenom','$nom',$matiere,$classe)");
            $msg = "Prof ajouté";
        }

        if ($action == 'edit_professeur') {
            $id = (int)$_POST['id'];
            $prenom = trim($_POST['prenom']);
            $nom = trim($_POST['nom']);
            $matiere = (int)$_POST['id_matiere'];
            $classe = (int)$_POST['id_classe'];

            $pdo->query("UPDATE professeurs SET prenom='$prenom', nom='$nom', id_matiere=$matiere, id_classe=$classe WHERE id=$id");
            $msg = "Prof modifié";
        }

        if ($action == 'delete_professeur') {
            $id = (int)$_POST['id'];
            $pdo->query("DELETE FROM professeurs WHERE id=$id");
            $msg = "Prof supprimé";
        }

    } catch (Exception $e) {
        $msg = "Erreur";
        $color = "red";
    }
}

$etudiants = $pdo->query("SELECT e.*, c.libelle FROM etudiants e LEFT JOIN classes c ON e.classe_id=c.id")->fetchAll();
$classes = $pdo->query("SELECT * FROM classes")->fetchAll();
$matieres = $pdo->query("SELECT * FROM matiere")->fetchAll();
$professeurs = $pdo->query("SELECT p.*, m.lib, c.libelle FROM professeurs p JOIN matiere m ON p.id_matiere=m.id JOIN classes c ON p.id_classe=c.id")->fetchAll();

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'etudiants';
?>