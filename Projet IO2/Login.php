<?php 
session_start(); 
include("fonctionPHP/fonctionLogin.php");
include('fonctionPHP/fonctionGet.php');
include("fonctionPHP/connect.php");
$con=connectToDb();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/styleLogin.css">
    <link rel="stylesheet" href="style/styleBody.css">
    <title>Document</title>
</head>
<body>
    
    <div class="link"><a href="index.php"><img src="img/backward.png" height="30" width="30"></a></div>
    <div class="login">
        <form action="" method="post">
            <div class="nickname"><img src="img/login.png"> <input type="text" name="nickname" required></div> <br>
            <div class="password"><img src="img/padlock.png" width="35" height="35"><input type="password" name="password" required></div> <br>
            <div class="submit"> <input type="submit" name="bool" value="Se connecter"></div>
        </form>
    </div>

    <?php 
    if (isset($_POST['bool'])){
        $arr=array("nickname"=>$_POST['nickname'],"password"=>$_POST['password']);
        if(verifie($con, $arr)){
        //    $_SESSION["connected"]=getId($con,$arr['nickname']);
           $_SESSION["connected"]=getId($con, $arr['nickname']);
           header("Location:home.php");
        }
        else {
            echo "Erreur";
        }
    }
?>
</body>
</html>