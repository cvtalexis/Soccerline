<?php
function verifie($con, $arr){
    $nickname=$arr['nickname'];
    $password=$arr['password'];
    $req="SELECT `nickname`, `password` FROM `users` WHERE nickname='$nickname'";
    $result = $con ->query($req);
    $ligne = $result->fetch_assoc();
    if (!$result || empty($ligne)){
        echo "Utilisateurs non existant sur Telmo.com ";
        return false;
    }
    else {
        if (md5($password) === $ligne["password"]) {
            return true;
        }
    }
}
?>