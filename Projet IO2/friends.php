<?php
session_start();
include('fonctionPHP/fonctionFollow.php');
include('fonctionPHP/fonctionGet.php');
include('fonctionPHP/fonctionFriends.php');
include('fonctionPHP/connect.php');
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
    <br>

     <?php 

        if (isset($_POST['isFollow'])) {
          $id2 = $_POST['isFollow'];
        
          if (isFollow($con, $_SESSION['connected'], $id2)) {
              unfollow($con, $_SESSION['connected'], $id2);
          } else {
              follow($con, $_SESSION['connected'], $id2);
          }
        }

        $rec = queryAmis($con, $_SESSION['connected']);
        $rec2 = queryUsers($con, $rec);

        affichePeople($con, $rec2);
    ?>
</body>
</html>