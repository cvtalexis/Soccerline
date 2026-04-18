<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <?php session_start(); ?>
    <title>Document</title>
    <link rel="stylesheet" href="style/styleIndex.css">
    <link rel="stylesheet" href="style/styleBody.css">
</head>
<body>
        <br> <br> <br>
        <?php include('fonctionPHP/fonctionDaffichage.php'); echo afficheSoccerLine(); ?>
                
    <div class="box">
        <div class="login">
            <form action="index.php" method="post">
                <button type="submit" name="bool1" class="boutonLogin"><h3>Se connecter</h3></button>
            </form>
        </div>
        <br> <br> <br>
        <div class="signup" class="boutonSignup">
            <form action="index.php" method="post">
                <button type="submit" name="bool2" class="boutonSignup"><h3>S'inscrire</h3></button>
            </form>
        </div>
    </div>
</body>
</html>
<?php 
    if(isset($_POST['bool1'])){
        header('Location:login.php');
    }
    if(isset($_POST['bool2'])){
        header('Location:SignUp.php');
    }
?>