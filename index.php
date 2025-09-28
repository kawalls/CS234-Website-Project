<?php 
    // WEBSITE NAME: PINDIT
    session_start();
    if (!isset($_SESSION["user"])) {
       header("Location: ./pages/server/login.php");
       exit;
    } 
    
    // Area to include main page.
    require "./pages/server/main.php";
?>
