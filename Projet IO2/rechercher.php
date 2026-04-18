<?php
session_start();
include('fonctionPHP/fonctionFollow.php');
include('fonctionPHP/fonctionGet.php');
include('fonctionPHP/connect.php');
include('fonctionPHP/fonctionSearch.php');
$con=connectToDb();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/styleSearch.css">
    <link rel="stylesheet" href="style/styleBody.css">
    <title>Document</title>
</head>
<body>
    <div class="retour"><a href="home.php"><img src="img/backward.png" height="30" width="30"></a></div>
    <div class="search">
        <form method="post" action="">
           <div class="nickname-input"> <input type="search" name="rec"></div>
           &nbsp;
            <div class="rec"><input type="submit" name="bool" value="Rechercher"></div>
        </form>
        
    </div>
    <br>
     <?php 
        if (isset($_POST['bool'])){
            $_SESSION['previousSearch'] = $_POST['rec'];
            $rec=rechercher($con, $_POST['rec']);
            affichePeople($con, $rec);
        }

        if (isset($_POST["isFollow"])) {
            $id1 = $_SESSION['connected'];
            $id2 = $_POST["isFollow"];

            if (isFollow($con, $id1, $id2)) {
              unfollow($con, $id1, $id2);
            } else {
              follow($con, $id1, $id2);
            }

            unset($_POST["isFollow"]);

            if (isset($_SESSION['previousSearch'])) {
                $rec = rechercher($con, $_SESSION['previousSearch']);
                affichePeople($con, $rec);
            }
          }
    ?>
    
</body>
</html>