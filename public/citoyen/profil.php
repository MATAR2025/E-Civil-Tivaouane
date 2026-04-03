<?php
    session_start();
    $conn=mysqli_connect("localhost","root","","e_civil");
    $id=$_SESSION['id_utilisateur'];
    $sql="SELECT*FROM user WHERE id='$id'";
    $result=mysqli_fetch_assoc($result,$sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Civil</title>
</head>
<body>
    <div>
        
    </div>
</body>
</html>