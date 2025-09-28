<?php 
    $result = TRUE;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $auth = new AuthPDO();
        $result = $auth->login($_POST['username'], $_POST['password']);

        if ($result == 1) {
            session_start();
            $_SESSION['user'] = $_POST['username'];
            header("Location: ../../index.php");
            exit();
        }  

    }

?>