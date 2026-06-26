<?php

use Dom\Document;

include "connection.php";

$uid = $_POST["u"];

// echo($uid);
if (empty($uid)) {
    echo ("Please Enter Your User Id");
} else {

    $rs = Database::search("SELECT * FROM user WHERE id = '" . $uid . "' AND user_type_id = '2'");
    $num = $rs->num_rows;
    if ($num == 1) {
        // echo("success");
        $d = $rs->fetch_assoc();
        if ($d["status"] == 1) {
            Database::iud("UPDATE user SET status = '0' WHERE id = '" . $uid . "'");
            echo ("Deactivate");
        } elseif ($d["status"] == 0) {
            Database::iud("UPDATE user SET status = '1' WHERE id = '" . $uid . "'");
            echo ("Activate");
        }
    } else {
        echo ("Invalid user Id");
    }
}

?>