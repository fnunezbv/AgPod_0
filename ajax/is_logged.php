<?php

session_start();
if (!isset($_SESSION['user_login_status']) AND $_SESSION['user_login_status'] == 0) {
    header("location: ../login.php");
    exit;
}