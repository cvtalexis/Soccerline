<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/styleTweetMatch.css">
    <link rel="stylesheet" href="style/styleCommentaire.css">
    <link rel="stylesheet" href="style/styleBody.css">
    
    <title>Document</title>
</head>
<body>
    <a href="home.php"><img src="img/backward.png" width=32 height=32></a>
    <?php 
    session_start();
    include('fonctionPHP/fonctionCommentaire.php');
    include('fonctionPHP/connect.php');
    include('fonctionPHP/fonctionHome.php');
    include('fonctionPHP/fonctionGet.php');
    include('fonctionPHP/fonctionTime.php');
    include('fonctionPHP/fonctionDeleteMatch.php');
    include('fonctionPHP/fonctionLike.php');
    $con=connectToDb(); 
    if (isset($_POST['delete'])) {
        $idMatch = $_POST['delete'];
        deleteMatch($con, $idMatch);
        header("Location: home.php");
        exit();
    }
    
    if (isset($_POST['isLike'])) {
        $idMatch = $_POST['isLike'];
        if (isLike($con, $idMatch)) {
            retirerLike($con, $idMatch);
        } else {
            liker($con, $idMatch);
        }
        unset($_POST['isLike']);
        header("Location: commentaire.php");
    }

    if (isset($_POST['idMatch'])){
        $idMatch=$_POST['idMatch'];
        $req='SELECT * FROM `match` WHERE `id`='.$idMatch;
        $result = $con -> query($req);
        $arrMatch = $result->fetch_assoc();
        afficherTweetMatchSansOption($con, $arrMatch);

    }
    else {
        header("Location:home.php");
    }
    if (isset($_POST['bool'])){
            addCommentaire($con, $_POST['texte'], $_SESSION['connected'], $idMatch);
    }

    ?>
    
    <form action="commentaire.php" method='post' class="ecrireCom">
        <textarea name="texte" id="" cols="50" rows="10" style="resize:none; background-color: rgb(166, 166, 166);"></textarea>
        <input type="hidden" name="bool">
        <input type="hidden" name='idMatch' value=<?php echo $idMatch;?>>&nbsp;
        <button type="submit"><img src="img/envoyer.png" width=30 height=30></button>
    </form>
    <br>
    <?php 
        afficheCommentairePourCeMatch($con, $idMatch);
    ?>


</body>
</html>