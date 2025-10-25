<?php
session_start();

// if not logged in, redirect to login.html
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}
?>