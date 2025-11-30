<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Formulaire Étudiant</h1>
        
        <?php
        if(isset($_GET['msg'])) {
            echo '<div class="alert success">' . htmlspecialchars($_GET['msg']) . '</div>';
        }
        if(isset($_GET['err'])) {
            echo '<div class="alert error">' . htmlspecialchars($_GET['err']) . '</div>';
        }
        ?>
        
        <form action="save.php" method="POST">
            <div class="row">
                <div class="col">
                    <label>Nom *</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="col">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="col">
                    <label>Téléphone</label>
                    <input type="tel" name="telephone">
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <label>Date de naissance *</label>
                    <input type="date" name="date_naissance" required>
                </div>
                <div class="col">
                    <label>Niveau *</label>
                    <select name="niveau_etude" required>
                        <option value="">Choisir...</option>
                        <option value="Licence">Licence</option>
                        <option value="Master">Master</option>
                        <option value="Doctorat">Doctorat</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Filière</label>
                <input type="text" name="filiere">
            </div>
            
            <div class="actions">
                <button type="submit" class="btn primary">Enregistrer</button>
                <a href="liste.php" class="btn">Voir la liste</a>
            </div>
        </form>
    </div>
</body>
</html>