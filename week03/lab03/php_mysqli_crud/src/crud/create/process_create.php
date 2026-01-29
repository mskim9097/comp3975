<?php
if (isset($_POST['create'])) {

    include("../../inc_db_params.php");
    include("../../utils.php");
    
    if ($conn !== FALSE) {
        mysqli_select_db($conn, $db_name);
        extract($_POST);

        $StudentId = sanitize_input($StudentId);
        $FirstName = sanitize_input($FirstName);
        $LastName = sanitize_input($LastName);
        $School = sanitize_input($School);
        $Email = sanitize_input($Email);

        $sql = "";
        $sql .= "INSERT INTO Students (StudentId, FirstName, LastName, School, Email) VALUES";
        $sql .= "(?, ?, ?, ?, ?)";
        /* create a prepared statement */
        if ($stmt = mysqli_prepare($conn, $sql)) {

            /* bind parameters for markers */
            mysqli_stmt_bind_param($stmt, "sssss", $StudentId, $FirstName, $LastName, $School, $Email);

            /* execute query */
            $exec = mysqli_stmt_execute($stmt);

            if ($exec === false) {
                error_log('mysqli execute() failed: ');
                error_log(print_r(htmlspecialchars($stmt->error), true));
            }
        }
    };

    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);

    if ($exec === true) {
        header('Location: ../list');
        exit;
    }
}
