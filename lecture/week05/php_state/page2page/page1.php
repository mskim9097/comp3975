<?php session_start(); ?>
<html>
<head><title>Session variables used across pages</title></head>
<body><p>
<?php
  $_SESSION["product1"] = "pen";
  $_SESSION["product2"] = "pencil";
  $_SESSION["product3"] = "marker";
  echo "The products have been registered";
?>
</p><a href="page2.php">Next</a>
</body></html>