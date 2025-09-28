<?php 
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../../index.php");
        exit();
    }
    require_once "../../scripts/AuthPDO.php";
    require "../../scripts/createpin.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PINDIT - Create Pin</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <style>
        body {
            background-color: #d6d6d6;
        }
    </style>
</head>
<body>
    <div id="top-content" class="w3-container w3-white w3-card w3-padding">
        <div class="w3-row">
            <div class="w3-center">
                <div class="w3-bar">
                    <a href="../../index.php"><img src="../../img/logo.png" alt="PINDIT Logo" class="w3-bar-item" style="width:175px;height:80px;"></a>
                </div>
            </div>
        </div>
    </div>

    <div class="w3-container w3-padding-large">
        <div class="w3-content" style="max-width:800px">
            <header class="w3-container w3-padding-16">
                <h1 class="w3-text-black">Create New Pin</h1>
            </header>
            
            <div class="w3-card w3-round w3-white w3-padding-16">
                <form class="w3-container" method="POST" action="./createpin.php">
                    <div class="w3-section">
                        <label class="w3-text-grey">Pin Title</label>
                        <input class="w3-input w3-border w3-round" type="text" name="title" maxlength="100" required>
                    </div>
                    
                    <div class="w3-section">
                        <label class="w3-text-grey">Pin Content</label>
                        <textarea class="w3-input w3-border w3-round" name="content" rows="10" maxlength="2500" required></textarea>
                    </div>
                    
                    <div class="w3-section w3-right-align">
                        <input type="submit" class="w3-button w3-orange w3-round-large" value="Create Pin">
                        <button class="w3-button w3-light-grey w3-round-large" type="reset">Clear</button>
                        <a href="../../index.php"><span class="w3-button w3-light-grey w3-round-large">Home</span><a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>