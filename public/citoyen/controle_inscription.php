<?php
    session_start();
    $host="localhost";
    $user="root";
    $passe="";
    $db_name="e_civil";
    
    $conn=mysqli_connect($host,$user,$passe,$db_name);
    if(mysqli_connect_errno()){
        die("Coonexion échouée ");
    }

    if(isset($_POST["submit"])){
        $nom=$_POST["nom"];
        $prenom=$_POST["prenom"];
        $nom_utilisateur=$_POST["email"];
        $passe=$_POST["passe1"];
        $passe_confirm=$_POST["passe2"];
    
    if($passe!==$passe_confirm){
        header("Location:inscription.php?error=password_mismatch");
        exit();
    }
    $passe_hashed=password_hash($passe,PASSWORD_DEFAULT);
            
    $sql="INSERT INTO user(nom,prenom,email,mot_de_passe) VALUES ('$nom','$prenom','$nom_utilisateur','$passe_hashed')";
    $result=mysqli_query($conn,$sql);
    if ($result){
        header("Location:login.php?msg=inscrit");
        exit();
    }
    else{
        echo "Erreur :".mysqli_error($conn);
    }
}
?>