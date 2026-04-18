
<?php 
    function addCommentaire($con, $text, $id, $idMatch){
        $req='INSERT INTO `commentaire`(`idMatch`, `idUserCom`, `texte`, `time`) VALUES ('.$idMatch.','.$id.',"'.$text.'","'.date("Y-m-d H:i:s").'")';
        $result = $con -> query($req);
        if (!$result){
            echo 'erreur sur addCommentaire';
        }
    }

    function getUserIdFromNickname($con, $nickname) {
        $req = "SELECT `id` FROM `users` WHERE `nickname` = '$nickname'";
        $result = $con->query($req);
    
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['id'];
        }
        return null;
    }

    function commentaire($con, $text, $photo, $nickname, $heure){
        $userId = getUserIdFromNickname($con, $nickname);

        echo '<div class="unCommentaire">
        <!-- photoUser -->
        <div class="photoUser">
             <a href="Profil.php?id='.$userId.'"><img src="'.$photo.'" class="pdpUserImage"></a>
        </div>
        <div class="coteDroitDuCom">
            <div class="nomUser">
                <div class="texteNomUser">'.$nickname.'</div>
            </div>
            <div class="commentaireTexte">
                <div class="commentaireTexteEcrit">'.$text.'</div>
            </div>
        </div>
        <div class="heureDuCom">
            <div class="heureDuComTexte">'.$heure.'</div>
        </div>
        </div>
        <br>';
    }
    function afficherUnCommentaire($con, $commentaire, $nickname){
        $photo="img/profils/".$nickname.".png";
        commentaire($con, $commentaire['texte'], $photo, $nickname, convertirTimeEnBien($commentaire['time']));
    }
    function afficheCommentairePourCeMatch($con, $idMatch){
        $req='SELECT * FROM `commentaire` WHERE `idMatch`='.$idMatch;
        $result = $con-> query($req);
        
        if (!$result){
            echo "erreur ";   
        }
        else {
            $arrayResult = array();  
            while ($ligne = $result->fetch_assoc()) {
                array_push($arrayResult, $ligne);
            }
            for ($i=count($arrayResult)-1 ; $i>=0; $i--){
                $arrUser=getTabUserWithId($con, $arrayResult[$i]['idUserCom']);
                afficherUnCommentaire($con, $arrayResult[$i],$arrUser['nickname']);
            }
        }
    }
    function boutonCommentaire($idMatch){
        return '
        <form action="commentaire.php" method="post">
            <button type="submit" name="idMatch" value='.$idMatch.' style="background-color: transparent;
            border: none;"><img src="img/speech-bubble.png" ></button>
        </form>';
    }
?>