<?php session_start(); ?>
<html>
<head><title>Accessing stored session variables</title></head>
<body><p>
<?php
  echo "You have chosen these products: ";
  echo "<ul><li>" . $_SESSION['product1'] . "</li>";
  echo "<li>" . $_SESSION['product2'] . "</li>";
  echo "<li>" . $_SESSION['product3'] . "</li></ul>";
?>
</p>
</body></html>