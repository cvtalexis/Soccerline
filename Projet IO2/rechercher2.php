<?php
session_start();
include('fonctionPHP/follow.php');
include('fonctionPHP/getId.php');
include('fonctionPHP/connect.php');
$con=connectToDb();
// fonction qui prend une con et une recherche et qui renvoie un tab de tab (chaque ligne une personne)
function rechercher($con, $rec){
    $user=$rec.'%';
    $req="SELECT * FROM `users` WHERE `nickname` LIKE '$user'";
    $result = $con-> query($req);
    if (!$result){
        echo "erreur ";
        
    }
    else {
        $arrayResult = array();  
        while ($ligne = $result->fetch_assoc()) {
            array_push($arrayResult, $ligne);
        }
        return $arrayResult;
    }
}

function affichePeople($con, $arr){
    for ($i=0 ; $i<count($arr) ; $i++){
        echo "<div class=\"user\">
        <div class= \"photo\"><img src=\"".$arr[$i]['pdp']."\" class=\"pdpImage\"></div>
        <div class=\"nickname\">
            <div class=\"nickname-text\">".$arr[$i]['nickname']."</div>
        </div>";
        if($_SESSION['connected'] != $arr[$i]['id']){
            
            echo "<div>".boutonFollow($con, $_SESSION['connected'], $arr[$i]['id'])."</div>";
        }
    echo "</div> <br>";
    }
}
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
        // include('connect.php');
        // $con=connectToDb();
        // if (isset($_POST['bool'])){
        //     $rec=rechercher($con, $_POST['rec']);
        //     affichePeople($con, $rec);
        // }

        // if (isset($_POST["isFollow"])) {
        //     $id1 = $_SESSION['connected'];
        //     $id2 = $_POST["isFollow"];

        //     if (isFollow($con, $id1, $id2)) {
        //       unfollow($con, $id1, $id2);
        //     } else {
        //       follow($con, $id1, $id2);
        //     }
      
        //     unset($_POST["isFollow"]);
        //   }
        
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