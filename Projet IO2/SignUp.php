<?php  
    
    include('fonctionPHP/fonctionSignUp.php');
    include("fonctionPHP/connect.php");
    $con = connectToDb();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style/styleSignUp.css">
    <link rel="stylesheet" href="style/styleBody.css">
    <title>Document</title>
</head>
<body>
    <div class="retour"><a href="index.php"><img src="img/backward.png" height="30" width="30"></a></div>

    <div class="formulaire">
        <form method="post" action="SignUp.php" enctype="multipart/form-data">
           <div class="lastname"> Lastname : <input type="text" name="lastname" maxlength=15 required></div> <br> <br>
           <div class="firstname" maxlength=15> Firstname : <input type="text" name="firstname"required></div> <br> <br>
           <div class="nickname"> Pseudo : <input type="text" name="nickname" maxlength=12 required></div> <br> <br>
           <div class="password"> password : <input type="password" name="password"required></div> <br> <br>
           <div class="city">City : <input type="text" name="city" required></div><br>
           <div class="age">
                <label for="age"></label>
                Age :<input type="number"  name="age" min="0" max="100" step="1" required>
            </div><br>
            <div class="pdp">
                Photo de Profil : <br>
                <input type="file" name="img_profil">
            </div>
            <br> <br>
           <div class="submit">
            <input type="hidden" name="bool">
                <input type="submit">
            </div>
        </form>
    </div>
    <?php
    if (isset($_POST["bool"])) {
            $arrayUser=array("lastname" => $_POST['lastname'],"firstname"=> $_POST['firstname'],"nickname"=> $_POST['nickname'],"password" => $_POST['password'],"city" => $_POST['city'],"age" => $_POST['age']);
            if (nicknameUnique($con, $arrayUser['nickname'])){
                $b=inscription($con, $arrayUser);
                if ($b){
                    header('Location:login.php');
                }
                else {
                    echo "Erreur ...";
                }
            }
            else {
                echo "Nickname déja existant, Veuillez le changer...";
            }
    }

?>
</body>
</html>