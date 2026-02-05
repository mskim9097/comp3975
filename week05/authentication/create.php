<?php
session_start(); 
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
}

$db = new SQLite3('school.sqlite');

$version = $db->querySingle('SELECT SQLITE_VERSION()');

echo "<br />version: " . $version . "<br />";

$SQL_create_table = "CREATE TABLE IF NOT EXISTS Students (
    StudentId VARCHAR(10) NOT NULL,
    FirstName VARCHAR(80),
    LastName VARCHAR(80),
    School VARCHAR(50),
    PRIMARY KEY (StudentId)
);";

$db->exec($SQL_create_table);

/*
$SQL_insert_data = "INSERT INTO Students (StudentId, FirstName, LastName, School) 
VALUES 
('A00111111', 'Tom', 'Max', 'Science'),
('A00222222', 'Ann', 'Fay', 'Mining'),
('A00333333', 'Joe', 'Sun', 'Nursing'),
('A00444444', 'Sue', 'Fox', 'Computing'),
('A00555555', 'Ben', 'Ray', 'Mining')
";

$db->exec($SQL_insert_data);
*/

$res = $db->query('SELECT * FROM Students');

while ($row = $res->fetchArray()) {
    echo "{$row['StudentId']} {$row['FirstName']} {$row['LastName']}  {$row['School']}<br />";
}

echo "<hr />";

$stm = $db->prepare('SELECT * FROM Students WHERE StudentId = ?');
$stm->bindValue(1, "A00333333", SQLITE3_TEXT);

$res = $stm->execute();

$row = $res->fetchArray(SQLITE3_NUM);
echo "<p>{$row[0]} {$row[1]} {$row[2]} {$row[3]}</p>";

echo "<hr />";

$stm = $db->prepare('SELECT * FROM Students WHERE StudentId = :id');
$stm->bindValue(':id', "A00555555", SQLITE3_TEXT);

$res = $stm->execute();

$row = $res->fetchArray(SQLITE3_NUM);
echo "<p>{$row[0]} {$row[1]} {$row[2]} {$row[3]}</p>"; 

echo "<hr />";
$sql = "";
$sql .= 'SELECT * FROM Students';
$sql .= ' WHERE FirstName = ? AND LastName = ?';
echo "<p>$sql</p>";
$stm = $db->prepare( $sql );

$firstName = 'Sue';
$lastName = 'Fox';

$stm->bindParam(1, $firstName);
$stm->bindParam(2, $lastName);

$res = $stm->execute();

$row = $res->fetchArray(SQLITE3_NUM);
echo "<p>{$row[0]} {$row[1]} {$row[2]} {$row[3]}</p>";

echo "<hr />";

$res = $db->query("SELECT * FROM Students");
$cols = $res->numColumns();

echo "<p>There are {$cols} columns in the result set.</p>";

echo "<hr />";

$res = $db->query("PRAGMA table_info(Students)");

while ($row = $res->fetchArray(SQLITE3_NUM)) {
    echo "<p>{$row[0]} {$row[1]} {$row[2]}  {$row[3]} </p>";
}

echo "<hr />";
echo "<h2>Another way to get column names</h2>";

$res = $db->query("SELECT * FROM Students");

$col0 = $res->columnName(0);
$col1 = $res->columnName(1);
$col2 = $res->columnName(2);
$col3 = $res->columnName(3);


$header = sprintf("%-10s %s %s %s\n", $col0, $col1, $col2, $col3);
echo "<p>$header</p>";

while ($row = $res->fetchArray()) {
    $line = sprintf("<p>%-10s %s %s %s</p>", $row[0], $row[1], $row[2], $row[3]);
    echo $line;
}

echo "<hr />";

$res = $db->query("SELECT name FROM sqlite_master WHERE type='table'");

$cols = $res->numColumns();

echo "<p>There are {$cols} columns in the result set.</p>";

while ($row = $res->fetchArray(SQLITE3_NUM)) {
    echo "<p>{$row[0]}</p>";
}

echo "<hr />";



# close database
$db->close();
?>