<?php
    require 'wifi.php';
    if($_SERVER["REQUEST_METHOD"] == 'POST'){
        $surname=$_POST['surname'];
        $password=$_POST['password'];


        $sql= "INSERT INTO zone(surname, password) VALUES('$surname', '$password') ";

        if($conn->query($sql)){
            if($password == 123 || $password == 000){
                echo "Connexion réussi <br>";
            }
            else{
                echo "Connexion echouée!";
            }
        }

        $conn->close();
    }
?>