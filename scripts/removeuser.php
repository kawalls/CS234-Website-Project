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

    $user_id = $_GET['id'];

    $auth->delete_user($user_id);
    header("Location: ../../pages/server/panel.php");
?>