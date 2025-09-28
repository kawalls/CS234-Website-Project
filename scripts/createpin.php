<?php 
    session_start();
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $auth = new AuthPDO();
        $auth->add_content(($_SESSION['user']), $_POST['title'], $_POST['content']);

        header("Location: ../../index.php");
    }

?>