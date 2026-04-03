<?php
    session_start();
    $host = "localhost";
    $user = "root";
    $passe = "";
    $db_name = "e_civil";

    $conn = mysqli_connect($host, $user, $passe, $db_name);

    if (!$conn) {
        die("La connexion a échoué : " . mysqli_connect_error());
    }

    if(isset($_POST["connexion"])){
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
        $mdp_saisi = $_POST["password"];

        $sql = "SELECT * FROM user WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if($row = mysqli_fetch_assoc($result)){
            if(password_verify($mdp_saisi, $row["mot_de_passe"])){
                
                // --- LA CORRECTION EST ICI ---
                // Vérifie dans phpMyAdmin si ta colonne s'appelle 'id' ou 'id_user'
                // Si elle s'appelle id_user, change en $row['id_user']
                $_SESSION['id_utilisateur'] = $row['id']; 
                
                $_SESSION['nom'] = $row['nom'];
                $_SESSION['prenom'] = $row['prenom'];
                
                header("Location: Dashboard.php"); // Attention à la majuscule "D"
                exit();
            } else {
                header("Location: login.php?error=1");
                exit();
            }
        } else {
            header("Location: login.php?error=1");
            exit();
        }
    }
?>