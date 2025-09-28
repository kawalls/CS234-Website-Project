<?php 
    if (!isset($_SESSION['user'])) {
        header("Location: ../../index.php");
        exit();
    }
    require "./scripts/AuthPDO.php";

    $auth = new AuthPDO();
    $my_id = $auth->get_id($_SESSION['user']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PINDIT Feed Page</title>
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
            <div class="w3-col" style="width:300px">
                <div class="w3-bar">
                    <img src="../../img/logo.png" alt="PINDIT Logo" class="w3-bar-item w3-circle" style="width:175px;height:80px;">
                </div>
            </div>
            <div class="w3-rest w3-right-align w3-padding-16">
                <?php 
                    if ($auth->is_admin($my_id) == 1) { echo "<a href=\"../../pages/server/panel.php\" class=\"w3-button w3-orange w3-round-large w3-margin-right\">Admin Panel</a>"; }
                ?>
                <a href="../../pages/server/createpin.php" class="w3-button w3-orange w3-round-large w3-margin-right">Create Pin</a>
                <a href="../scripts/logout.php" class="w3-button w3-light-grey w3-round-large">Logout</a>
            </div>
        </div>
    </div>

    <div class="w3-container w3-padding-large">
        <div class="w3-content" style="max-width:800px">
            <header class="w3-container w3-padding-16">
                <h1 class="w3-text-orange">Your Feed</h1>
            </header>
            
            <?php
            $contents = $auth->get_data("content");

            foreach ($contents as $content) {
                $title = $content['title'];
                $message = $content['message'];
                $date = $content['created_at'];

                $user_id = $content['user_id'];
                $content_id = $content['content_id'];
                
                $username = $auth->get_user($user_id);
            
                if ($auth->is_admin($my_id) == 1) {
                    echo "
                    <div class=\"w3-container w3-padding-16\">
                        <div class=\"w3-card w3-round w3-white w3-margin-bottom\">
                            <div class=\"w3-container w3-border-top w3-border-orange\" style=\"border-width:3px!important;\">
                                <h3 class=\"w3-padding-16 w3-border-bottom w3-border-light-grey\">
                                    $title
                                </h3>
                                <div class=\"w3-container w3-padding-16\">
                                    <p>$message</p>
                                    <div class=\"w3-row\">
                                        <div class=\"w3-col m6\">
                                            <p class=\"w3-text-grey w3-small\">Posted by $username | $date</p>
                                        </div>
                                        <div class=\"w3-col m6 w3-right-align\">
                                            <a href=\"../scripts/deletepin.php?id=$content_id\" class=\"w3-button w3-orange w3-round-large w3-tiny\">Delete post</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> ";
                    
                } else {
                    echo "
                    <div class=\"w3-container w3-padding-16\">
                        <div class=\"w3-card w3-round w3-white w3-margin-bottom\">
                            <div class=\"w3-container w3-border-top w3-border-orange\" style=\"border-width:3px!important;\">
                                <h3 class=\"w3-padding-16 w3-border-bottom w3-border-light-grey\">
                                    $title
                                </h3>
                                <div class=\"w3-container w3-padding-16\">
                                    <p>$message</p>
                                    <div class=\"w3-row\">
                                        <div class=\"w3-col m6\">
                                            <p class=\"w3-text-grey w3-small\">Posted by $username | $date</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> ";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>