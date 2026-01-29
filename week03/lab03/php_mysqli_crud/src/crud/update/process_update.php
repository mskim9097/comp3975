<?php
if (isset($_POST['update'])) {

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
        $sql .= " UPDATE Students SET FirstName=?, LastName=?, School=?, Email=?";
        $sql .= " WHERE StudentId=?";

        /* create a prepared statement */
        if ($stmt = mysqli_prepare($conn, $sql)) {

            /* bind parameters for markers */
            mysqli_stmt_bind_param($stmt, "sssss", $FirstName, $LastName, $School, $Email, $StudentId);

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
