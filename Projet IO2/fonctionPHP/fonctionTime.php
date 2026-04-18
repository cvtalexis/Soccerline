<?php 
    function convertirTimeEnBien($time){
        //2023-05-03 10:57:12
        $res="";
        for ($i=2 ; $i<strlen($time)-3 ; $i++ ) {
            if (substr($time,$i,1)=='-'){
                $res=$res.'/';
            }
            else {
                $res=$res.substr($time,$i,1);
            }
        }
        return $res;
    }

?>