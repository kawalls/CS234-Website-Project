<?php 
    $result = TRUE;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $auth = new AuthPDO();
        $result = $auth->register($_POST['username'], $_POST['email'], $_POST['password'], $_POST['confirm-password']);

        if ($result == 1) {
            header("Location: ../../index.php");
            exit();
        }  

    }

?>