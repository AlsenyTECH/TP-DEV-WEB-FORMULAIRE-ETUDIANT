<?php

require_once 'config.php';

$search = $_GET['q'] ?? '';

try {
    $db = db();
    
    if(!empty($search)) {
        $sql = "SELECT * FROM etudiants 
                WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR filiere LIKE ?
                ORDER BY date_inscription DESC";
        $stmt = $db->prepare($sql);
        $term = "%$search%";
        $stmt->execute([$term, $term, $term, $term]);
    } else {
        $sql = "SELECT * FROM etudiants ORDER BY date_inscription DESC";
        $stmt = $db->query($sql);
    }
    
    $etudiants = $stmt->fetchAll();
    
} catch(PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste Étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Liste des Étudiants</h1>
        
        <?php
        if(isset($_GET['msg'])) {
            echo '<div class="alert success">' . htmlspecialchars($_GET['msg']) . '</div>';
        }
        ?>
        
        <div class="toolbar">
            <form method="GET" class="search-form">
                <input type="text" name="q" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn">Rechercher</button>
                <?php if($search): ?>
                    <a href="liste.php" class="btn">Réinitialiser</a>
                <?php endif; ?>
            </form>
            <a href="index.php" class="btn primary">Ajouter</a>
        </div>
        
        <?php if(count($etudiants) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Niveau</th>
                        <th>Filière</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($etudiants as $et): ?>
                        <tr>
                            <td><?= htmlspecialchars($et['nom']) ?></td>
                            <td><?= htmlspecialchars($et['prenom']) ?></td>
                            <td><?= htmlspecialchars($et['email']) ?></td>
                            <td><?= $et['telephone'] ?: '-' ?></td>
                            <td><span class="badge <?= strtolower($et['niveau_etude']) ?>"><?= $et['niveau_etude'] ?></span></td>
                            <td><?= $et['filiere'] ?: '-' ?></td>
                            <td class="actions-cell">
                                <a href="edit.php?id=<?= $et['id'] ?>" class="btn-icon edit" title="Modifier">✏️</a>
                                <a href="delete.php?id=<?= $et['id'] ?>" class="btn-icon delete" 
                                   onclick="return confirm('Supprimer cet étudiant ?')" title="Supprimer">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="info">
                Total: <?= count($etudiants) ?> étudiant(s)
                <?php if($search): ?>
                    - Résultats pour "<?= htmlspecialchars($search) ?>"
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="alert">Aucun étudiant trouvé</div>
        <?php endif; ?>
    </div>
</body>
</html>