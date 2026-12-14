<?php
// Include at the top of every page that needs login (not register/login)
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
