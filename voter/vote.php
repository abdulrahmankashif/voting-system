<?php
session_start();
echo "Welcome, " . $_SESSION['user_name'] . " (" . $_SESSION['user_role'] . ")";
?>

