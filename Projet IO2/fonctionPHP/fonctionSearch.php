<?php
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
        <div class= \"photo\"><a href=\"Profil.php?id=".$arr[$i]['id']."\"><img src=\"".$arr[$i]['pdp']."\" class=\"pdpImage\"></a></div>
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