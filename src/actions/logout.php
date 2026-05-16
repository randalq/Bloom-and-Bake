
<?php
/*
    Member: Layan Al Mesfer
    Purpose: th let the user logout
*/
session_start();
session_destroy();
header("Location: ../pages/HomePage.php");
exit();
?>