<?php

require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$tel = trim($_POST['telephone'] ?? '');
$ddn = trim($_POST['date_naissance'] ?? '');
$niveau = trim($_POST['niveau_etude'] ?? '');
$filiere = trim($_POST['filiere'] ?? '');

$errors = [];

if(empty($nom) || strlen($nom) < 2) {
    $errors[] = "Nom invalide";
}

if(empty($prenom) || strlen($prenom) < 2) {
    $errors[] = "Prénom invalide";
}

if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email invalide";
}

if(empty($ddn)) {
    $errors[] = "Date de naissance requise";
} else {
    $today = new DateTime();
    $birth = new DateTime($ddn);
    $age = $today->diff($birth)->y;
    if($age < 16 || $age > 100) {
        $errors[] = "Age non valide";
    }
}

$niveaux_ok = ['Licence', 'Master', 'Doctorat'];
if(!in_array($niveau, $niveaux_ok)) {
    $errors[] = "Niveau non valide";
}

if(count($errors) > 0) {
    $msg = implode(', ', $errors);
    header('Location: index.php?err=' . urlencode($msg));
    exit;
}

try {
    $db = db();
    $sql = "INSERT INTO etudiants (nom, prenom, email, telephone, date_naissance, niveau_etude, filiere) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$nom, $prenom, $email, $tel, $ddn, $niveau, $filiere]);
    
    header('Location: index.php?msg=Étudiant ajouté avec succès');
    exit;
    
} catch(PDOException $e) {
    if($e->getCode() == 23000) {
        $msg = "Cet email existe déjà";
    } else {
        $msg = "Erreur: " . $e->getMessage();
    }
    header('Location: index.php?err=' . urlencode($msg));
    exit;
}
?>