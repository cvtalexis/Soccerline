<?php 

function connectToDb(){
    $user = 'root';
    $pass = '';
    $db = 'projet_io2';
    $conn = new mysqli('localhost', $user, $pass, $db) or die("Unable to connect");
    return $conn;
}
?>