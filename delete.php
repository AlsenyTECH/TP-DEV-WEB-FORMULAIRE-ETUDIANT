<?php

require_once 'config.php';

$id = $_GET['id'] ?? null;

if(!$id) {
    header('Location: liste.php');
    exit;
}

try {
    $db = db();
    
    $sql = "DELETE FROM etudiants WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);
    
    header('Location: liste.php?msg=Étudiant supprimé');
    exit;
    
} catch(PDOException $e) {
    header('Location: liste.php?err=Erreur de suppression');
    exit;
}
?>