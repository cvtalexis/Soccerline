<?php 
function afficherTweetMatch($con, $arr){
    // On traduit les nombres en vic def et nul.
    $res=$arr['resultat'];
    if ($res==0){
        $res="Défaite";
        $x=0;
    }
    else if ($res==2){
        $res="Victoire";
        $x=2;
    }
    else if ($res==1){
        $res="Nul";
        $x=1;
    }
    else {
        $res="non renseigner";
        $x=3;
    }
    //score :
    $score=$arr['score'];
    //description :
    $desc=$arr['description'];
    //photo :
    $photo=$arr['photo'];
    //options :
        $tabUser=getTabUserWithId($con, $arr['idUser']);
        //pdp :
            $pdp=$tabUser['pdp'];
            $nickname=$tabUser['nickname'];
        //like :
        $idMatch=$arr['id'];
        //commentaire :

        //time :
        $time=convertirTimeEnBien($arr['time']);
        if (isAuthor($con, $arr['id'], $_SESSION['connected'])) {
            $deleteButton = '
            <form method="post" style="display:inline;">
                <input type="hidden" name="delete" value="' . $arr['id'] . '" />
                <button type="submit" class="delete-btn" style="background: none; border: none; padding: 0;">
                    <img src="img/delete.png" style="height: 32px; width: 32px;" class="deleteImage">
                </button>
            </form>';

        
        } else {
            $deleteButton = '';
        }
        
        $likeButton = '<div class="like"><div class="boutonLike">' . boutonLike($con, $idMatch) . '</div></div>';

        $commentButton = '<div class="commentaire">'.boutonCommentaire($idMatch).'</div>';

        $iconsContainer = '<div class="LikeEtCom">
                ' . $deleteButton . $likeButton . $commentButton . '
           </div>';

        echo '</div></div><br>';
    echo '  <section id="'.$arr['id'].'">
    <div class="tweetMatch">
    <div class="gauche">

        <div class="resultat'.$x.'">
            <div class="res'.$x.'">'."$res".'</div>
            <div class="score">
                <div class="scoreEcrit">
                    '.$score.'
                </div>
            </div>
        </div>
        <div class="description">
            <div class="desc">'."$desc".'</div>
        </div> 
    </div>
    <div class="photo">
    <img src="'.$photo.'" class="photoImage">
    </div>
    <div class="optionsTweet">
        <div class="pdp">
            <div class="pdpPhoto">
                <a href="Profil.php?id=' . $arr['idUser'] . '" class="pdp-link"><img src="'.$pdp.'" class="photoImage"></a>
            </div>
            <div class="pdpNickname">'.
                $nickname
            .'</div>
        </div>
         ' . $iconsContainer . '
        <div class="time">'."$time".'</div>
</div> 
</section>
<br>';
}
function afficherTweetMatchSansOption($con, $arr){
    // On traduit les nombres en vic def et nul.
    $res=$arr['resultat'];
    if ($res==0){
        $res="Défaite";
        $x=0;
    }
    else if ($res==2){
        $res="Victoire";
        $x=2;
    }
    else if ($res==1){
        $res="Nul";
        $x=1;
    }
    else {
        $res="non renseigner";
        $x=3;
    }
    //score :
    $score=$arr['score'];
    //description :
    $desc=$arr['description'];
    //photo :
    $photo=$arr['photo'];
    //options :
        $tabUser=getTabUserWithId($con, $arr['idUser']);
        //pdp :
            $pdp=$tabUser['pdp'];
            $nickname=$tabUser['nickname'];
        //like :

        //commentaire :

        //time :
        $time=convertirTimeEnBien($arr['time']);
        

        echo '</div></div><br>';
    echo '  <section id="'.$arr['id'].'">
    <div class="tweetMatch">
    <div class="gauche">

        <div class="resultat'.$x.'">
            <div class="res'.$x.'">'."$res".'</div>
            <div class="score">
                <div class="scoreEcrit">
                    '.$score.'
                </div>
            </div>
        </div>
        <div class="description">
            <div class="desc">'."$desc".'</div>
        </div> 
    </div>
    <div class="photo">
    <img src="'.$photo.'" class="photoImage">
    </div>
    <div class="optionsTweet">
        <div class="pdp">
            <div class="pdpPhoto">
                <a href="Profil.php?id=' . $arr['idUser'] . '" class="pdp-link"><img src="'.$pdp.'" class="photoImage"></a>
            </div>
            <div class="pdpNickname">'.
                $nickname
            .'</div>
        </div>
         
        <div class="time">'."$time".'</div>
</div> 
</section>
<br>';
}

function afficheTout($con){
    $req='SELECT * FROM `match` WHERE 1';
    $result = $con-> query($req);
    if (!$result){
        echo "erreur ";   
    }
    else {
        $arrayResult = array();  
        while ($ligne = $result->fetch_assoc()) {
            array_push($arrayResult, $ligne);
        }
        for ($i=count($arrayResult)-1 ; $i>=0 ; $i--){
            afficherTweetMatch($con, $arrayResult[$i]);
        }
    }

}
?>