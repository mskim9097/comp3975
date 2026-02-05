<?php
session_start();
extract($_POST);

// make a connecrtion to the database
// and find the user with the given username and password

if ($username == "john@doe.ca" && $password == "1234") {
    $_SESSION['authenticated'] = true;
    header("Location: index.php");
} else {
    header("Location: login.php");
}

?>