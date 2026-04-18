<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/styleAddMatch.css">
    <link rel="stylesheet" href="style/styleBody.css">
    <?php session_start(); ?>
    <title>Document</title>
</head>
<body>
    
    <div class="ballon-form">
        <a href="home.php"><img src="img/backward.png" height=32     width=32></a>
        <div class="match">
            <form action="addMatch.php" method="post" enctype="multipart/form-data">
                <!--Resultat-->
                <div class="resultat">
                    <input type="radio" name="res" class="res vic" id="res-a" value=2 required>
                    <label for="res-a">Victoire</label>
                    <input type="radio" name="res" class="res nul" id="res-b" value=1>
                    <label for="res-b">Nul</label>
                    <input type="radio" name="res" class="res def" id="res-c" value=0 >
                    <label for="res-c">Défaite</label>
                </div>
                <br>
                <!--Score-->
                <div class="score">
                    <div class="score1">
                        <label for="note"> </label>
                        <input type="number"  name="nbr1" min="0" max="15" step="1" value="0" required>
                    </div>
                    <div class="tiret"><img src="img/remove.png" height=30 width=30></div>
                    <div class="score2">
                         <input type="number"  name="nbr2" min="0" max="15" step="1" value="0" required>
                    </div>
                </div>
                <br>
                <!--Description-->
                <div class="desc">
                    <div class="descTitre">
                        <label for="description">Description :</label><br />
                    </div>
                    <textarea name="description" id="description" rows="10" cols="50" maxlength=120></textarea>
                </div>
                <br>
                <!-- Ajouter une photo de La team -->
                <div class="pdp" style="color:white;">
                    
                    Photo du Match :
                        <br> 
                    <input type="file" name="postImage" >
                </div>
                <br>
                <!-- <input type="submit" name="bool"> -->
                <button type="submit" name="bool" class="boutonSubmit">Publier</button>

                </form>   
        </div>
    </div>

    <?php
    include('fonctionPHP/connect.php');
    include('fonctionPHP/fonctionGet.php');
    include('fonctionPHP/fonctionAddMatch.php');
    $con=connectToDb();
        if(isset($_POST['bool'])){
            envoyerMatchDb($con, $_POST);
            header('Location:home.php');
            

        }
            
    ?>
</body>
</html>