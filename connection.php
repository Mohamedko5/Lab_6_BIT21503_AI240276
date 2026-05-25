<?php

$link = mysqli_connect("localhost", "root", "", "shoutbox");

if(!$link){
    die("Connection Failed: " . mysqli_connect_error());
}

?>