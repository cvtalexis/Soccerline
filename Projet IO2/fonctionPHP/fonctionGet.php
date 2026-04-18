<?php
function getId($con, $nickname){
    $req="SELECT * FROM `users` WHERE `nickname`='$nickname';";
    $result=$con ->query($req);
    $Ligne=$result ->fetch_assoc();
    if (!empty($Ligne)){
        return $Ligne['id'];
    }
}
function getTabMatchWithId($con, $id){
    $req="SELECT * FROM `match` WHERE `idUser`=$id";
    $result=$con-> query($req);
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
    function getTabUserWithId($con, $id){
        $req="SELECT * FROM `users` WHERE `id`=$id";
        $result=$con-> query($req);
        if (!$result){
            echo "erreur ";
            
        }
        else {
            $arrayResult = array(); 
            while ($ligne = $result->fetch_assoc()) {
                array_push($arrayResult, $ligne);
            }
            return $arrayResult[0];
        
        }
    }
    function getPlusGrandIdMatch($con){
        $req='SELECT * FROM `match` ORDER BY id DESC LIMIT 1;';
        $result=$con-> query($req);
        $Ligne=$result->fetch_assoc();
        return $Ligne['id'];
    }

    


?>