<?php
function envoyerMatchDb($con, $arr){
        //id
        $id=$_SESSION['connected'];
        //res
        if ($arr['res']==2){
            $arr['res']=2;
        }
        else if($arr['res']==1) {
            $arr['res']=1;
        }
        else {
            $arr['res']=0;
        }
        //score
        $score=$_POST['nbr1']."-".$_POST['nbr2'];
        $res=$arr['res'];
        $text=$arr['description'];
        $text=htmlentities($text);
        $num=getPlusGrandIdMatch($con)+1;
        $photo = "img/posts/".$num.".png" ;
        move_uploaded_file($_FILES["postImage"]["tmp_name"],$photo);
        $req='INSERT INTO `match`(`resultat`,`score`,`photo`,`description`, `time`, `idUser`) VALUES ('.$res.',"'.$score.'","'.$photo.'","'.$text.'","'.date("Y-m-d H:i:s").'",'.$id.')';
        $result = $con-> query($req);
        if (!$result){
            echo "Erreur 403";
        }
    }
    ?>