<!DOCTYPE html>
<html lang="en">
<head>
<title>Products and Categories</title>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
<?php
     echo "Minsu Kim<br/>";
     echo "Student ID: A01424659";
?>
<h1>Products and Categories</h1>

<?php
include("./inc_db_northwind.php");
if ($DBConnect !== FALSE) {
     $TableName = "Products";
     $SQLstring = "
          SELECT p.ProductID, p.ProductName, p.UnitPrice, c.CategoryName
          FROM $TableName p
          JOIN Categories c ON p.CategoryID = c.CategoryID
          ";
     if ($QueryResult = @mysqli_query($DBConnect, $SQLstring)) {
          echo "<table width='100%'  class='table table-striped'>\n";
          echo "<tr><th>Product ID</th><th>Name</th><th>Unit Price</th><th>Category Name</th></tr>\n";
          while ($Row = mysqli_fetch_array($QueryResult, MYSQLI_ASSOC)) {
               echo "<tr><td>{$Row['ProductID']}</td>";
               echo "<td>{$Row['ProductName']}</td>";
               echo "<td>$" . number_format((float)$Row['UnitPrice'], 2) . "</td>";
               echo "<td>{$Row['CategoryName']}</td></tr>\n";
          };
          echo "</table>\n";

          echo "<p>Your query returned the above "
               . mysqli_num_rows($QueryResult)
               . " rows and ". mysqli_num_fields($QueryResult)
               . " columns.</p>";

          mysqli_free_result($QueryResult);
          
     }
     mysqli_close($DBConnect);
}
?>

</div>
</body>
</html>