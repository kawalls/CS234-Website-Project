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

    $content_id = $_GET['id'];

    $auth->delete_content($content_id);
    header("Location: ../../index.php");

?>