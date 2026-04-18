<?php
session_start();
include('fonctionPHP/fonctionFollow.php');
include('fonctionPHP/fonctionGet.php');
include('fonctionPHP/fonctionTime.php');
include('fonctionPHP/fonctionDeleteMatch.php');
include('fonctionPHP/fonctionLike.php');
include('fonctionPHP/fonctionCommentaire.php');
include('fonctionPHP/fonctionHome.php');
include('fonctionPHP/connect.php');
$con = connectToDb();

if (isset($_GET['id'])) {
    $userId = $_GET['id'];
} else {
    die("Erreur : ID utilisateur non défini.");
}

// Traiter les requêtes de follow/unfollow
if (isset($_POST["isFollow"])) {
    $id1 = $_SESSION['connected'];
    $id2 = $_POST["isFollow"];

    if (isFollow($con, $id1, $id2)) {
        unfollow($con, $id1, $id2);
    } else {
        follow($con, $id1, $id2);
    }

    // Rafraîchir la page pour mettre à jour l'état du bouton
    header("Refresh:0");
}

// Récupération des informations du profil
$req = "SELECT * FROM users WHERE id = $userId";
$result = $con->query($req);

if ($result->num_rows == 1) {
    $userInfo = $result->fetch_assoc();
} else {
    die("Erreur lors de la récupération des informations de profil.");
}

function getMatchsByUser($con, $userId) {
    $matchs = array();
    $req = "SELECT * FROM `match` WHERE `idUser` = $userId ORDER BY `time` DESC";
    $result = $con->query($req);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $matchs[] = $row;
        }
    } else {
        echo "Erreur lors de la récupération des matchs publiés.";
    }

    return $matchs;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/styleBody.css">
    <link rel="stylesheet" href="style/styleProfil.css">
    <link rel="stylesheet" href="style/styleTweetMatch.css">
    <title>Profil de <?php echo $userInfo['nickname']; ?></title>
</head>
<body>
    <div class="retour"><a href="home.php"><img src="img/backward.png" height="30" width="30"></a></div>
    <div class="profil-header">
        <div class="profil-image">
            <img src="<?php echo $userInfo['pdp']; ?>" alt="Photo de profil">
        </div>
        <div class="profil-info">
            <div class="nickname">
                <p class="nickname-text"><?php echo $userInfo['nickname']; ?></p>
            </div>
            <div class="description">
                <div class="info-item lastname">Nom : <?php echo $userInfo['lastname']; ?></div>
                <div class="info-item firstname">Prénom : <?php echo $userInfo['firstname']; ?></div>
                <div class="info-item age">Age : <?php echo $userInfo['age']; ?> ans</div>
                <div class="info-item city">Ville : <?php echo $userInfo['city']; ?></div>
            </div>
            <div class="follow-container">
                <?php echo boutonFollow($con, $_SESSION['connected'], $userId, 'profil.php?u=' . $userInfo['nickname']); ?>
                <div class="followers-count">
                    <p><?php echo getFollowerCount($con, $userId); ?> followers</p>
                </div>
            </div>
        </div>
    </div>
    <?php
            // Récupère les matchs de l'utilisateur
        $matchs = getMatchsByUser($con, $userId);

        // Affiche les matchs de l'utilisateur
        foreach ($matchs as $match) {
            afficherTweetMatchSansOption($con, $match);
        }
    ?>
</body>
</html>