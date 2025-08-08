<?php
    $host="localhost";
    $user= "root";
    $pass= "";
    $db= "wifi";

    $conn = new mysqli($host,$user,$pass,$db);

    if( $conn->connect_error){
        die("Base de données nom atteinte.". $conn->connect_error);
    }
?>