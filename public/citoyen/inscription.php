<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Civil Tivaouane - Inscription</title>
    <link rel="stylesheet" href="style-inscription.css">
</head>
<body>
    <div class="register-wrapper">
        <div class="register-container">
            <header>
                <h1>E-Civil Tivaouane</h1>
                <p class="subtitle">Créez votre compte citoyen en quelques secondes</p>
            </header>

            <form method="POST" action="controle_inscription.php">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" id="nom" required placeholder="Ex: Sall">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" id="prenom" required placeholder="Ex: Modou">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" name="email" id="email" required placeholder="votre@email.sn">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="passe1">Mot de passe</label>
                        <input type="password" name="passe1" id="passe1" minlength="8" required placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label for="passe2">Confirmation</label>
                        <input type="password" name="passe2" id="passe2" minlength="8" required placeholder="••••••••">
                    </div>
                </div>

                <div class="button-actions">
                    <button type="submit" name="submit" class="btn btn-submit">Créer mon compte</button>
                    <button type="reset" class="btn btn-reset">Effacer</button>
                </div>
                <div class="form-footer">
                    <p>Vous avez déjà un compte ? <a href="login.php">Connectez-vous ici</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>