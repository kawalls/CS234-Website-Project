<?php 
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../../index.php");
        exit();
    }

    require "./AuthPDO.php";

    $auth = new AuthPDO();

    $my_id = $auth->get_id($_SESSION['user']);
    
    if ($auth->is_admin($my_id) != 1) {
        header("Location: ../../index.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $auth->register($_POST['username'], $_POST['email'], $_POST['password'], $_POST['password'], $_POST['role']);
    }
    
    header("Location: ../../pages/server/panel.php");
?>