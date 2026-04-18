<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="style/styleHome.css">
    <link rel="stylesheet" href="style/styleTweetMatch.css">
    <link rel="stylesheet" href="style/styleBody.css">
    <?php session_start(); ?>
</head>
<body>
    
    <?php 
    include('fonctionPHP/connect.php');
    include('fonctionPHP/fonctionTime.php');
    include('fonctionPHP/fonctionLike.php');
    include('fonctionPHP/fonctionGet.php');
    include('fonctionPHP/fonctionDeleteMatch.php');
    include('fonctionPHP/fonctionCommentaire.php');
    include('fonctionPHP/fonctionHome.php');
    include('fonctionPHP/fonctionDaffichage.php');
     $con=connectToDb();
    // Si l'user n'est pas connecter sa le renvoie a index. Et deconnexion gérer aussi
        if (isset($_POST['logout'])){
        session_destroy();
        $_SESSION=array();
        }
        if (!isset($_SESSION["connected"])){
            header("Location:index.php");
        }

    // Supprimer un match si on clique sur le bouton Supprimer
        if (isset($_POST['delete'])) {
            $idMatch = $_POST['delete'];
            deleteMatch($con, $idMatch);
        }

    ?>

    <header id="head">
        <div class="acceuil">
            <div><a href="home.php"><img src="img/maison-silhouette-noire-sans-porte.png" height="40"width="40"></a></div>
            <div class="home"><h1>Home</h1></div>
        </div>

        <div class="options">
            <div class="rechercher"><a href="rechercher.php"><img src="img/recherche-a-la-loupe (1).png" height="40"width="40" ></a></div>

            <div class="account" ><a href="profil.php?id=<?php echo $_SESSION['connected']; ?>"><img src="img/utilisateur (2).png" height="40"width="40"></a></div>

            <div class="friends"><a href="friends.php"><img src="img/silhouette-dutilisateurs-multiples (3).png" height="40"width="40" ></a></div>
        

            <div class="logout"><form action="home.php" method=post><button type=submit name=logout style="background-color: transparent; border:none;"><img src="img/turn-off.png" height="40"width="40"></button></form></div>
        </div>
    </header>
    <br>
                <!-- TimeLine -->
    <!-- Titre + addMatch --> 
       
    <div class="TimeLine">
    <div class="SoccerLine"> 
        <?php echo afficheSoccerLine(); ?>
            <div class="add" >
            <a href="addMatch.php">
                <div class="icones">
                &nbsp;<img src="img/plus.png" height="32" width="32">&nbsp;<img src="img/football-field.png" height="38" width="38">
                </div>
            </a>
            </div>
        </div>
    </div>
    <br>
    <!-- post des match -->

    <div class="EspaceRestant">
        <?php
            afficheTout($con);
        ?>
    </div>
    
    <footer >
        <a href="#head">
            <img src="img/arrow-up.png" height="40" width="40">
        </a>
        <div class="footerFin"></div>
    </footer>
</body>
</html>