<?php

require_once 'config.php';

$id = $_GET['id'] ?? null;

if(!$id) {
    header('Location: liste.php');
    exit;
}

try {
    $db = db();
    
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $tel = trim($_POST['telephone'] ?? '');
        $ddn = trim($_POST['date_naissance'] ?? '');
        $niveau = trim($_POST['niveau_etude'] ?? '');
        $filiere = trim($_POST['filiere'] ?? '');
        
        $errors = [];
        
        if(empty($nom) || strlen($nom) < 2) $errors[] = "Nom invalide";
        if(empty($prenom) || strlen($prenom) < 2) $errors[] = "Prénom invalide";
        if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
        
        $niveaux = ['Licence', 'Master', 'Doctorat'];
        if(!in_array($niveau, $niveaux)) $errors[] = "Niveau invalide";
        
        if(count($errors) > 0) {
            $err_msg = implode(', ', $errors);
        } else {
            $sql = "UPDATE etudiants SET nom=?, prenom=?, email=?, telephone=?, 
                    date_naissance=?, niveau_etude=?, filiere=? WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$nom, $prenom, $email, $tel, $ddn, $niveau, $filiere, $id]);
            
            header('Location: liste.php?msg=Modification effectuée');
            exit;
        }
    }
    
    $sql = "SELECT * FROM etudiants WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);
    $etudiant = $stmt->fetch();
    
    if(!$etudiant) {
        header('Location: liste.php');
        exit;
    }
    
} catch(PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier l'étudiant</h1>
        
        <?php if(isset($err_msg)): ?>
            <div class="alert error"><?= htmlspecialchars($err_msg) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col">
                    <label>Nom *</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>
                </div>
                <div class="col">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required>
                </div>
                <div class="col">
                    <label>Téléphone</label>
                    <input type="tel" name="telephone" value="<?= htmlspecialchars($etudiant['telephone']) ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <label>Date de naissance *</label>
                    <input type="date" name="date_naissance" value="<?= $etudiant['date_naissance'] ?>" required>
                </div>
                <div class="col">
                    <label>Niveau *</label>
                    <select name="niveau_etude" required>
                        <option value="">Choisir...</option>
                        <?php 
                        $niveaux = ['Licence', 'Master', 'Doctorat'];
                        foreach($niveaux as $n): 
                            $selected = ($n == $etudiant['niveau_etude']) ? 'selected' : '';
                        ?>
                            <option value="<?= $n ?>" <?= $selected ?>><?= $n ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Filière</label>
                <input type="text" name="filiere" value="<?= htmlspecialchars($etudiant['filiere']) ?>">
            </div>
            
            <div class="actions">
                <button type="submit" class="btn primary">Enregistrer</button>
                <a href="liste.php" class="btn">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>