<?php 
    require_once "../../scripts/AuthPDO.php";
    require_once "../../scripts/signup.php"; 
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>PINDIT Signup</title>
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
        <link rel="stylesheet" href="../../custom.css">
        <style>
            body {
                background-color: #d6d6d6;
            }
            
            div#main-content {
                background-color: white;  
            }
        </style>
    </head>
    <body>
         <div id="main-content" class="w3-round-xxlarge w3-display-middle w3-border-black w3-border">
            <div id="web-logo-div">
                <img alt="website logo" src="../../img/logo.png">
            </div>
            
            <?php if ($result != 1) { echo "<p style=\"color:red;text-align:center;\">$result</p>"; } ?>

            <div id="main-form-div">
                <form method="POST" action="./signup.php">

                    <div id="username" class="login">
                        <input type="text" name="username" placeholder="Enter username" class="w3-border login" maxlength="16" required>
                    </div>
                    <br>

                    
                    <div id="email" class="login">
                        <input type="email" name="email" placeholder="Enter email" class="w3-border login" maxlength="100" required>
                    </div>
                    <br>

                    <div id="password" class="login">
                        <input type="password" name="password" placeholder="Enter password" class="w3-border login" maxlength="255" required>
                    </div>
                    <br>
                    
                    <div id="confirm-password" class="login">
                        <input type="password" name="confirm-password" placeholder="Confirm password" class="w3-border login" maxlength="255" required>
                    </div>
                    <br>

                    <div id="submit-button" class="login-button">
                        <input type="submit" value="Register" class="w3-button w3-orange w3-hover-dark w3-round-large" style="width:75%;height:45px;">
                    </div>
                </form>
            </div>

            <div style="margin-left:22%;">
                <p>Already have an account? <a href="./login.php" style="color: #ef8e05;">Login</a></p>
            </div>
            <br>
            <?php echo "<p>$test</p>"; ?>

         </div>
    </body>
</html>