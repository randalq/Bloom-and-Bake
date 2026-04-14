<?php
/*
    Member: Dema Alghamdi
    Purpose: Logs out the admin by destroying the 
    session and redirecting to the login page.
*/
session_start();
session_destroy();
header("Location: AdminLogin.php");
exit();
?>