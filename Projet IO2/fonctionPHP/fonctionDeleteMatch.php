<?php
function deleteMatch($con, $idMatch) {
    $deleteCommentsReq = "DELETE FROM `commentaire` WHERE `idMatch` = $idMatch";
    $deleteCommentsResult = $con->query($deleteCommentsReq);
    if (!$deleteCommentsResult) {
        echo "Erreur lors de la suppression des commentaires liés au match...<br>";
        echo "Erreur SQL: " . $con->error;
        return;
    }

    $req = "DELETE FROM `match` WHERE `id` = $idMatch";
    $result = $con->query($req);
    if (!$result) {
        echo "Erreur lors de la suppression du match...";
        echo "Erreur SQL: " . $con->error;
    }
}

function isAdmin($con, $userId) {
    $req = "SELECT `isAdmin` FROM `users` WHERE `id` = $userId";
    $result = $con->query($req);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['isAdmin'] == 1;
    }
    return false;
}

function isAuthor($con, $idMatch, $userId) {
    if(isAdmin($con, $userId)){
        return true;
    }

    $req = "SELECT `idUser` FROM `match` WHERE `id` = $idMatch";
    $result = $con->query($req);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['idUser'] == $userId;
    }
    return false;
}
?>