<?php include("../../inc_header.php"); ?>

<h1>List of Students</h1>

<p>
    <a href="/crud/create/create.php" class="btn btn-small btn-success">Create New</a>
</p>

<?php
include("../../inc_db_params.php");

if ($conn !== FALSE) {
    // Create database if not exists
    @mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db_name;");

    // Select the database
    mysqli_select_db($conn, $db_name);

    // Create table if not exists
    $tableName = "Students";
    @mysqli_query($conn, "CREATE TABLE IF NOT EXISTS $tableName (
            StudentId VARCHAR(10) NOT NULL,
            FirstName VARCHAR(80),
            LastName VARCHAR(80),
            School VARCHAR(50),
            Email VARCHAR(255),
            PRIMARY KEY (StudentId)
        );");

    // Insert sample data if table is empty
    $result = mysqli_query($conn, "SELECT COUNT(*) AS count FROM $tableName");
    $count = $result->fetch_object()->count;

    if ($count == 0) {
        mysqli_query($conn, "INSERT INTO $tableName (StudentId, FirstName, LastName, School, Email) 
            VALUES 
            ('A00111111', 'Tom', 'Max', 'Science', 'tom.max@my.bcit.ca'),
            ('A00222222', 'Ann', 'Fay', 'Mining', 'ann.fay@my.bcit.ca'),
            ('A00333333', 'Joe', 'Sun', 'Nursing', 'joe.sun@my.bcit.ca'),
            ('A00444444', 'Sue', 'Fox', 'Computing', 'sue.fox@my.bcit.ca'),
            ('A00555555', 'Ben', 'Ray', 'Mining', 'ben.ray@my.bcit.ca')
            ");
    }

    $SQLstring = "SELECT * FROM $tableName";
    if ($QueryResult = @mysqli_query($conn, $SQLstring)) {
        echo "<table width='100%' class='table table-striped'>\n";
        echo "<tr><th>Student ID</th>" .
             "<th>First Name</th>" .
             "<th>Last Name</th>" .
             "<th>School</th>" .
             "<th>Email</th>" .
             "<th>&nbsp;</th></tr>\n";
        while ($Row = mysqli_fetch_array($QueryResult, MYSQLI_NUM)) {
            echo "<tr><td>{$Row[0]}</td>";
            echo "<td>{$Row[1]}</td>";
            echo "<td>{$Row[2]}</td>";
            echo "<td>{$Row[3]}</td>";
            echo "<td>{$Row[4]}</td>";
            echo "<td>";
            echo "<a class='btn btn-small btn-primary' href='/crud/display/display.php?id={$Row[0]}'>disp</a>";
            echo "&nbsp;";
            echo "<a class='btn btn-small btn-warning' href='/crud/update/update.php?id={$Row[0]}'>upd</a>";
            echo "&nbsp;";
            echo "<a class='btn btn-small btn-danger' href='/crud/delete/delete.php?id={$Row[0]}'>del</a>";
            echo "</td></tr>\n";
        };
        echo "</table>\n";

        echo "<p>Your query returned the above "
            . mysqli_num_rows($QueryResult)
            . " rows and " . mysqli_num_fields($QueryResult)
            . " columns.</p>";

        mysqli_free_result($QueryResult);
    }

    mysqli_close($conn);
}

?>

<?php include("../../inc_footer.php"); ?>