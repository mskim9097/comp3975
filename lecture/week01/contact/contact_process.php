<?php include("../includes/header.php"); ?>

<?php 
    extract($_POST);
    if (isset($fn) && strlen($fn)>0) {
        echo htmlspecialchars($fn) . "<br />";
    } else {
        echo "<p class='alert alert-danger'>First Name is required.</p>";
    }
    if (isset($ln) && strlen($ln)>0) {
        echo htmlspecialchars($ln) . "<br />";
    } else {
        echo "<p class='alert alert-danger'>Last Name is required.</p>";
    }
    if (isset($email) && strlen($email)>0 
        && str_contains($email, '@')
        && str_contains($email, '.')
    ) {
        echo htmlspecialchars($email) . "<br />";
    } else {
        echo "<p class='alert alert-danger'>Email is incorrect.</p>";
    }
?>

<?php include("../includes/footer.php"); ?>