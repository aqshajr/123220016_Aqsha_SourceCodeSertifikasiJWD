<?php
    $hostname    = "localhost"; 
    $username    = "root"; 
    $password    = "";
    $database    = "first_living"; 

    $konek    = new mysqli($hostname, $username, $password, $database); 

    if($konek->connect_error) { 
        die("Error : ".$konek->connect_error);
    }
?>