
<?php 
function inscription($con, $arrayUser){
    $lastname = mysqli_real_escape_string($con, $arrayUser['lastname']);
    $firstname = mysqli_real_escape_string($con, $arrayUser['firstname']);
    $nickname = mysqli_real_escape_string($con, $arrayUser['nickname']);
    $password = mysqli_real_escape_string($con, $arrayUser['password']);
    $city = mysqli_real_escape_string($con, $arrayUser['city']);
    $age = mysqli_real_escape_string($con, $arrayUser['age']);
    $password = md5($password);
    $emplac = "img/profils/" . $arrayUser["nickname"].".png" ;
    move_uploaded_file($_FILES["img_profil"]["tmp_name"],$emplac);
    $req = "INSERT INTO `users`(`lastname`, `firstname`, `nickname`, `password`,`city`,`age`,`pdp`) VALUES ('$lastname', '$firstname', '$nickname', '$password','$city',$age,'$emplac')";
    $result = $con ->query($req);
    if (!$result) {
        return false;
    }
    else {
        return true;
    }
}
function nicknameUnique($con, $nickname){
    $req="SELECT `nickname` FROM `users` WHERE `nickname`='$nickname'";
    $result= $con -> query($req);
    $ligne = $result->fetch_assoc();
    if (empty($Ligne)){
        return true;
    }
    else {
        return false;
    }
}


?>