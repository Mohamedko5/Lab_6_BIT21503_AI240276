<?php

require_once("connection.php");

if(isset($_POST['shout']) && $_POST['shout'] != ""){
    $message = mysqli_real_escape_string($link, $_POST['shout']);

    $query = "INSERT INTO shouts(shout_text) VALUES ('$message')";
    mysqli_query($link, $query);
}

header("Location: index.php");
exit();

?>