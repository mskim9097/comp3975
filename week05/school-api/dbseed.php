<?php
$db = new SQLite3('school1.db');

/* Create table */
$SQL_create_table = "
CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firstname TEXT NOT NULL,
    lastname  TEXT NOT NULL,
    school    TEXT NOT NULL
);
";
$db->exec($SQL_create_table);

/* Insert sample data (only if table is empty) */
$count = $db->querySingle("SELECT COUNT(*) FROM students");

if ($count == 0) {
    $SQL_insert_data = "
    INSERT INTO students (firstname, lastname, school) VALUES
        ('Mark', 'Fisher','Computing'),
        ('Lisa', 'Fisher','Computing'),
        ('Judy', 'Fisher','Computing'),
        ('Jane', 'Smith','Nursing'),
        ('Mary', 'Smith','Nursing'),
        ('Andy', 'Smith','Nursing'),
        ('Bill', 'Smith','Business'),
        ('Fred', 'Plumber','Business'),
        ('Anna', 'Plumber','Business');
    ";
    $db->exec($SQL_insert_data);
}

$db->close();
?>