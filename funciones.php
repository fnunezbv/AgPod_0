<?php

function get_row($table, $row, $id, $equal) {

    global $con;
    $query = mysqli_query($con, "select $row from $table where $id='$equal'");
    $rw    = mysqli_fetch_array($query);
    $value = $rw[$row];
    return $value;
}

function Null_2_CeroDec($valorNull) {
    if (is_null($valorNull)) {
        return 0.00;
    } else {
        return $valorNull;
    }
}

