<?php 
session_start(); 
// Connexion à la base de données
$host = "localhost";
$user = "root";
$passe = "";
$db_name = "e_civil";
$conn = mysqli_connect($host, $user, $passe, $db_name);

// Vérification de la connexion
if (!$conn) { die("Connexion échouée"); }


$id_user = $_SESSION['id_utilisateur'];
$action = isset($_GET['action']) ? $_GET['action'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-dashboard.css">
    <link rel="stylesheet" href="nouvelle_demande.css">
    <title>E-Civil Tivaouane</title>
    <style>
        /* Styles pour les tableaux et badges */
        .table-container { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { background: #f9fbf9; color: #2d5a27; font-weight: 600; }
        .status { padding: 6px 12px; border-radius: 20px; font-size: 0.8em; font-weight: bold; }
        .status-attente { background: #fff8e1; color: #f57f17; }
        .status-termine { background: #e8f5e9; color: #2e7d32; }
        .btn-download { color: #1a73e8; text-decoration: none; font-weight: bold; }
        .btn-download:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="content-logo">
            <img src="logo.png" alt="logo e-civil" class="logo">
            <p>MAIRIE DE TIVAOUANE</p>
            <h1>E-CIVIL</h1>
            <p>PORTAIL CITOYEN</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="Dashboard.php" class="<?= empty($action) ? 'active' : '' ?>">Tableau de bord</a></li>
            <li><a href="Dashboard.php?action=nouvelle_demande" class="<?= ($action == 'nouvelle_demande') ? 'active' : '' ?>">Nouvelle Demande</a></li>
            <li><a href="Dashboard.php?action=mes_documents" class="<?= ($action == 'mes_documents') ? 'active' : '' ?>">Mes Documents</a></li>
            <li><a href="Dashboard.php?action=suivi" class="<?= ($action == 'suivi') ? 'active' : '' ?>">Suivi de Demande</a></li>
            <li><a href="Dashboard.php?action=mon_profil" class="<?= ($action == 'mon_profil') ? 'active' : '' ?>">Mon profil</a></li>
            <li><a href="logout.php" class="logout">Déconnexion</a></li>
        </ul>
    </nav>

    <main>
        <div class="main-header">
            <h1 class="text-entete">E-Civil Tivaouane</h1>
            <div class="header-content">
                <?php 
                // Récupère l'heure actuelle au format 24h (00 à 23)
                $heure = date('H'); 

                // Détermine le message selon l'heure
                if ($heure >= 06 && $heure < 18) {
                    $salutation = "Bonjour";
                } else {
                    $salutation = "Bonsoir";
                }

                echo "<strong>" . $salutation . ", " . htmlspecialchars($_SESSION['prenom'] . " " . $_SESSION['nom']) . "</strong>"; 
            ?>
            </div>
        </div>

        <?php if ($action == 'nouvelle_demande') : ?>
            <div class="form-container">
                <h2>Lancer une nouvelle demande</h2>
                <form action="traitement_nouvelle_demande.php" method="POST" class="styled-form">
                    <div class="form-group">
                        <label for="type_acte">Type d'acte demandé</label>
                        <select name="type_acte" id="type_acte" required>
                            <option value="Naissance">Acte de Naissance</option>
                            <option value="Mariage">Acte de Mariage</option>
                            <option value="Décès">Acte de Décès</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Nom concerné</label><input type="text" name="nom_concerne" required></div>
                        <div class="form-group"><label>Prénom concerné</label><input type="text" name="prenom_concerne" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Date de l'événement</label><input type="date" name="date_evenement" required></div>
                        <div class="form-group"><label>Lieu</label><input type="text" name="lieu_evenement" placeholder="Ex: Hopital de Tivaouane" required></div>
                    </div>
                    <div class="button-group-form">
                        <button type="submit" name="envoyer" class="btn-submit-form">Envoyer la demande</button>
                    </div>
                </form>
            </div>

        <?php elseif ($action == 'suivi') : ?>
            <div class="table-container">
                <h2>Suivi de mes dossiers</h2>
                <table>
                    <thead>
                        <tr><th>Type</th><th>Nom concerné</th><th>Statut</th><th>Date Demande</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM demandes WHERE id_utilisateur = '$id_user' ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?= $row['type_acte'] ?></td>
                                <td><?= $row['prenom_concerne'].' '.$row['nom_concerne'] ?></td>
                                <td><span class="status <?= ($row['statut'] == 'En attente') ? 'status-attente' : 'status-termine' ?>"><?= $row['statut'] ?></span></td>
                                <td><?= $row['date_evenement'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($action == 'mes_documents') : ?>
            <div class="table-container">
                <h2>Mes Documents Disponibles</h2>
                <p>Téléchargez vos actes officiels une fois qu'ils sont signés.</p>
                <table>
                    <thead>
                        <tr><th>Document</th><th>Date de délivrance</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        // On n'affiche que les demandes ayant le statut 'Terminé'
                        $res = mysqli_query($conn, "SELECT * FROM demandes WHERE id_utilisateur = '$id_user' AND statut = 'Terminé'");
                        if(mysqli_num_rows($res) > 0):
                            while($row = mysqli_fetch_assoc($res)): ?>
                                <tr>
                                    <td>Acte de <?= $row['type_acte'] ?> - <?= $row['nom_concerne'] ?></td>
                                    <td>Date de signature</td>
                                    <td><a href="generer_pdf.php?id=<?= $row['id'] ?>" class="btn-download">📥 Télécharger (PDF)</a></td>
                                </tr>
                            <?php endwhile;
                        else: echo "<tr><td colspan='3'>Aucun document prêt pour le moment.</td></tr>"; endif; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($action == 'mon_profil') : ?>
            <div class="form-container">
                <h2>Mes Informations Personnel</h2>
                <form action="traitement_profil.php" method="POST" class="styled-form">
                    <div class="form-row">
                        <div class="form-group"><label>Nom</label><input type="text" value="<?= $_SESSION['nom'] ?>" readonly></div>
                        <div class="form-group"><label>Prénom</label><input type="text" value="<?= $_SESSION['prenom'] ?>" readonly></div>
                    </div>
                    <div class="form-group"><label>Email</label><input type="email" value="mbow@tivaouane.sn" readonly></div>
                    <p><small>* Pour modifier vos informations, veuillez contacter le service informatique de la Mairie.</small></p>
                </form>
            </div>

        <?php else : ?>
            <section class="section1">
                <h1>Bienvenue, <?= $_SESSION['prenom'] ?> !</h1>
                <p>Gérez vos formalités administratives en toute simplicité depuis votre espace sécurisé.</p>
            </section>
            <div class="service-content">
                <div class="section2"><h3>Demander un Acte</h3><a href="Dashboard.php?action=nouvelle_demande">Lancer</a></div>
                <div class="section3"><h3>Suivi Dossier</h3><a href="Dashboard.php?action=suivi">Consulter</a></div>
                <div class="section4"><h3>Mes Documents</h3><a href="Dashboard.php?action=mes_documents">Voir</a></div>
            </div>
        <?php endif; ?>
        <footer class="dashboard-footer"> <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> Mairie de Tivaouane - Système E-Civil. Tous droits réservés.</p>
            <ul class="footer-links">
                <li><a href="#">Aide</a></li>
                <li><a href="#">Conditions d'utilisation</a></li>
                <li><a href="#">Contact Support</a></li>
            </ul>
        </div>
    </footer>
    </main>
</body>
</html>