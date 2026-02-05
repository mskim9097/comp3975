<?php session_start(); 
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Welcome to my super dooper website</p>
    <p>
        <a href="logout.php">Logout</a>
    </p>
</body>
</html>