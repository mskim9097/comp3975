<?php include("./includes/header.php"); ?>

<?php
    echo "Minsu Kim";
    $zodiac = array("Monkey",
    "Rooster",
    "Dog",
    "Pig",
    "Rat",
    "Ox",
    "Tiger",
    "Rabbit",
    "Dragon",
    "Snake",
    "Horse",
    "Goat");
?>

<form method="post" action="">
    Year: <input type="text" name="year">
    <br>
    <button type="submit" name="submitBtn" class="btn btn-primary">
        Get Zodiac
    </button>
    <button type="reset" class="btn btn-success">
        Clear
    </button>
</form>

<?php
    extract($_POST);
    if (isset($year) && $year >= 1900 && $year <= 2027) {
        $remainder = $year % 12;
        $imagePath = "./images/" . $zodiac[$remainder] . ".png";
        echo "<p class='alert alert-success'>Your zodiac is $zodiac[$remainder].<br><img src ='$imagePath'/></p>";
    } else if (isset($_POST['submitBtn'])){
        echo "<p class='alert alert-danger'>Year must be between 1900 and next year. Please try again.</p><br/>";
    } 
?>

<?php include("./includes/footer.php"); ?>