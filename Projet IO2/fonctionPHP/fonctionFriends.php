<?php
function queryAmis($con, $id){
  $req1="SELECT `user2` FROM `amis` WHERE `user1`= $id";
  $result1 = $con-> query($req1);

  $req2="SELECT `user1` FROM `amis` WHERE `user2`= $id";
  $result2 = $con-> query($req2);
  
  $arrayResult = array();  

  if ($result1) {
    while ($ligne = $result1 -> fetch_assoc()) {
      array_push($arrayResult, $ligne["user2"]);
    }
  }
  
  if ($result2) {
    while ($ligne = $result2 -> fetch_assoc()) {
      array_push($arrayResult, $ligne["user1"]);
    }
  }

  return $arrayResult;
}

function queryUsers($con, $arr) {
  $arrayResult = array(); 

  for ($i = 0; $i < count($arr); $i++){
    $userId = $arr[$i];
    $req = "SELECT * FROM `users` WHERE `id`= $userId";
    $result = $con-> query($req);

    while ($ligne = $result->fetch_assoc()) {
      array_push($arrayResult, $ligne);
    }
  }

  return $arrayResult;
}

function affichePeople($con, $arr){
  if (count($arr) == 0) {
    echo "<span style=\"color: white;font-family: Noto Sans, sans-serif;\">Aucun ami à afficher</span>";
  } else {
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
  }}
}
?>