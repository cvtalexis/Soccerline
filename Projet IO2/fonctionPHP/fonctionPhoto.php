<?php 
    $emplac = "img/profils/" . $_POST["pseudo"].".png" ;
    move_uploaded_file($_FILES["img_profil"]["tmp_name"],$emplac);
    include('connect.php');
    $conn=connectToDb();
    $ajout = 'INSERT INTO usertest VALUES ("'.$_POST["pseudo"].'", "'.$emplac.'") ; ' ;
    mysqli_query ($conn , $ajout ) ;
    // R e d i r e c t i o n v e r s l a page q ui a f f i c h e l ’ image de p r o f i l
    $pseudo = $_POST["pseudo"] ;
    header ("Location:resultat.php?pseudo=$pseudo") ;
?>