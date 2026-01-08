<?php include("../includes/header.php"); ?>

<?php
    if (isset($_POST['fn']) && strlen($_POST['fn']) > 0) {
        echo htmlspecialchars($_POST['fn']) . "<br/>";
    } else if (isset($_POST['submitBtn'])) {
        echo "<p class='alert alert-danger'>First Name is required.</p><br/>";
    }

    if (isset($_POST['ln']) && strlen($_POST['ln']) > 0) {
        echo htmlspecialchars($_POST['ln']) . "<br/>";
    } else if (isset($_POST['submitBtn'])) {
        echo "<p class='alert alert-danger'>Last Name is required.</p><br/>";
    }
?>

<form method="post" action="">
    First Name: <input type="text" name="fn">
    <br>
    Last Name: <input type="text" name="ln">
    <br>
    <input type="submit" name="submitBtn">
</form>

<?php include("../includes/footer.php"); ?>