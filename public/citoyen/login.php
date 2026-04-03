<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-login.css">
    <title>E-Civil Tivaouane - Connexion</title>
</head>
<body>
    <div class="login-wrapper"> <div class="login-container"> <h2>E-CIVIL TIVAOUANE</h2>
            <p class="subtitle">Connexion Citoyen</p>

            <?php if(isset($_GET['msg']) && $_GET['msg']=='inscrit'): ?>
                <div class="alert-success">
                    <p>Inscription réussie ! Connectez-vous.</p>
                </div>
            <?php endif ?>

            <form method="POST" action="controle_login.php">
                <div class="input-group">
                    <label for="email">Adresse E-mail</label>
                    <input type="email" name="email" required placeholder="votre@email.com">
                </div>

                <div class="input-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>

                <div class="button-group">
                    <input type="submit" value="Se connecter" name="connexion" class="btn btn-primary">
                    <input type="reset" value="Annuler" class="btn btn-secondary">
                </div>
            </form>
            
            <p style="margin-top: 20px; color: #666; font-size: 0.9rem;">
                Pas encore de compte ? <a href="inscription.php" style="color: #1b5e20; font-weight: bold;">S'inscrire</a>
            </p>
        </div>
    </div>
</body>
</html>