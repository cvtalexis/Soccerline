<?php 
// Fonction mettre un like .
    function liker($con, $idMatch){
        $req="INSERT INTO `like`(`idUser`, `idMatch`, `time`) VALUES (".$_SESSION['connected'].",".$idMatch.",'".date("Y-m-d H:i:s")."');";
        $result = $con-> query($req);
        if (!$result){
            echo "Erreur liker...";
        }
    }
// Fonction retirer un like
    function retirerLike($con, $idMatch){
        $req='DELETE FROM `like` WHERE `idUser`='.$_SESSION['connected'].' && `idMatch`='.$idMatch.'';
        $result = $con-> query($req);
        if (!$result){
            echo "Erreur retirerLike...";
        }
    }
// isLike? qui prend un IdMatch et dit si l'utilisateur conneceter l'a liker ou non.
    function isLike($con, $idMatch){
        $req='SELECT `id`, `idUser`, `idMatch`, `time` FROM `like` WHERE `idUser`='.$_SESSION['connected'].' && `idMatch`='.$idMatch;
        $result = $con-> query($req);
        $ligne = $result->fetch_assoc();
        if (empty($ligne)){
            return false;
        }
        return true;
    }
// Fonction nombre de like
    function nbrDeLikes($con, $idMatch){
        $req='SELECT `id`, `idUser`, `idMatch`, `time` FROM `like` WHERE`idMatch`='.$idMatch;
        $result = $con-> query($req);
        $x=0;
        $arrayResult = array();  
        while ($ligne = $result->fetch_assoc()) {
            $x++;
        }
        return $x;
    }

    function boutonLike($con, $idMatch){
        if (isset($_POST["isLike"])) {
            if ($_POST["isLike"] == $idMatch) {
                if (isLike($con, $idMatch)) {
                    retirerlike($con, $idMatch);
                } else {
                    liker($con, $idMatch);
                }                    
                unset($_POST["isLike"]);
            }
        }

        if (isLike($con, $idMatch)){
            return '<form method="post" action="home.php#' . $idMatch . '">
            <input type="hidden" name="isLike" value="'.$idMatch.'" />
            <button type="submit" class="like-btn">
                <img src="img/heart.png" alt="heart.png" class="like-img"/>
                <span class="like-count"style="margin:0">'.nbrDeLikes($con, $idMatch).'</span>
            </button>
        </form>';
        }
        else {
            return '<form method="post" action="home.php#' . $idMatch . '">
            <input type="hidden" name="isLike" value="'.$idMatch.'" />
            <button type="submit" class="like-btn">
                <img src="img/heart (1).png" alt="heart.png" class="like-img" />
                <span class="like-count"style="margin:0">'.nbrDeLikes($con, $idMatch).'</span>
            </button>
        </form>';
        }
    }
    
    
?>
