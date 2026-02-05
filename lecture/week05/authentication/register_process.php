<?php
extract($_POST);

echo "username: $username<br>";
echo "password: $password<br>";
echo "confirmpassword: $confirmpassword<br>";

// check if the password and confirm password are the same
// if they are not the same, display an error message
// and redrect to register.php

// save the username and password into the database

// for now, i will assume that a user with email john@doe.ca 
// and password 1234 is already in the database
?>

<p>
    <a href="login.php">Login</a>
</p>