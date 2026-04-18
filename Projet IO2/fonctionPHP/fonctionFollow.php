<?php 
  function isFollow($con, $id1, $id2) {
    $req1="SELECT * FROM `amis` WHERE `user1`= $id1 && `user2`= $id2";
    $result1 = $con-> query($req1);
    $ligne1 = $result1->fetch_assoc();

    $req2="SELECT * FROM `amis` WHERE `user2`= $id2 && `user1`= $id1";
    $result2 = $con-> query($req2);
    $ligne2 = $result2->fetch_assoc();

    if (empty($ligne) && empty($ligne2)){
      return false;
    }

    return true;
  }

  function unfollow($con, $id1, $id2) {    
    $req1 = "DELETE FROM `amis` WHERE `user1` = $id1 && `user2`= $id2";
    $con-> query($req1);

    $req2 = "DELETE FROM `amis` WHERE `user1` = $id2 && `user2`= $id1";
    $con-> query($req2);
  }

  function follow($con, $id1, $id2) {
    $req="INSERT INTO `amis`(`user1`, `user2`, `time`) VALUES (".$id1.",".$id2.",'".date("Y-m-d H:i:s")."');";
    $con-> query($req);
  }

  function getFollowerCount($con, $userId) {
      $req = "SELECT COUNT(*) as count FROM `amis` WHERE `user2` = $userId";
      $result = $con->query($req);

      if ($result) {
          $row = $result->fetch_assoc();
          return $row['count'];
      } else {
          return 0;
      }
  }

  function boutonFollow($con, $id1, $id2) {
    if ($id1 == $id2){
      return '';
    }

    if (isFollow($con, $id1, $id2)) {
      return '<form method="post" >
      <button type="submit" name="isFollow" value="'.$id2.'" class="follow">Unfollow</button>
      </form>';
    } else {
      return '<form method="post" >
      <button type="submit" name="isFollow" value="'.$id2.'" class="follow">Follow</button>
      </form>';
    }
  }
?>