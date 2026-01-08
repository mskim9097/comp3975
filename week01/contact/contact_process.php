<?php

use function PHPSTORM_META\type;

 include("../includes/header.php"); ?>

<?php
    extract($_POST);
    if (isset($fn) && strlen($fn) > 0) {
        echo htmlspecialchars($fn) . "<br/>";
    } else {
        echo "<p class='alert alert-danger'>First Name is required.</p><br/>";
    }
    if (isset($ln) && strlen($ln) > 0) {
        echo htmlspecialchars($ln) . "<br/>";
    } else {
        echo "<p class='alert alert-danger'>Last Name is required.</p><br/>";
    }
    if (isset($email) && strlen($email) > 0 
        && str_contains($email, '@')
        && str_contains($email, '.')
        ) {
            echo htmlspecialchars($email) . "<br/>";
    } else {
        echo "<p class='alert alert-danger'>Email is required.</p><br/>";
    }
?>

<?php include("../includes/header.php"); ?>