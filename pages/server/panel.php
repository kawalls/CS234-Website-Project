<?php 
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../../index.php");
        exit();
    }
    require_once "../../scripts/AuthPDO.php";
    
    $auth = new AuthPDO();
    $user_id = $auth->get_id($_SESSION['user']);
    if ($auth->is_admin($user_id) != 1) {
        header("Location: ../../index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PINDIT - Admin Panel</title>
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
                <h1 class="w3-text-black">Admin User Management</h1>
            </header>
            
            <div class="w3-card w3-round w3-white w3-padding-16 w3-margin-bottom">
                <div class="w3-container w3-border-bottom w3-border-orange" style="border-width:3px!important;">
                    <h2>Add New User</h2>
                </div>
                <form class="w3-container w3-padding-16" method="POST" action="../../scripts/adduser.php">
                    <input type="hidden" name="action" value="add_user">
                    
                    <div class="w3-section">
                        <label class="w3-text-grey">Username</label>
                        <input class="w3-input w3-border w3-round" type="text" name="username" required>
                    </div>
                    
                    <div class="w3-section">
                        <label class="w3-text-grey">Email</label>
                        <input class="w3-input w3-border w3-round" type="email" name="email" required>
                    </div>
                    
                    <div class="w3-section">
                        <label class="w3-text-grey">Password</label>
                        <input class="w3-input w3-border w3-round" type="password" name="password" required>
                    </div>
                    
                    <div class="w3-section">
                        <label class="w3-text-grey">User Role</label>
                        <select class="w3-select w3-border w3-round" name="role">
                            <option value="0" selected>Regular User</option>
                            <option value="1">Administrator</option>
                        </select>
                    </div>
                    
                    <div class="w3-section w3-right-align">
                        <input type="submit" class="w3-button w3-orange w3-round-large" value="Add User">
                        <button class="w3-button w3-light-grey w3-round-large" type="reset">Clear</button>
                    </div>
                </form>
            </div>
            
            <div class="w3-card w3-round w3-white w3-padding-16">
                <div class="w3-container w3-border-bottom w3-border-orange" style="border-width:3px!important;">
                    <h2>Manage Users</h2>
                </div>
                
                <div class="w3-container w3-padding-16">
                    <table class="w3-table w3-striped w3-bordered">
                        <thead>
                            <tr class="w3-orange">
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th> </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $contents = $auth->get_data("registration");
                            foreach ($contents as $user) {

                                    $username = $user['username'];
                                    
                                    $role = ($auth->is_admin($user['id']) == 1) ? "Admin" : "User";

                                    echo '<tr>';
                                    echo '<td>' . $user['username'] . '</td>';
                                    echo '<td>' . $user['email'] . '</td>';
                                    echo '<td>' . $role . '</td>';
                                    if ($_SESSION['user'] != $user['username']) {
                                    echo '<td>
                                        <a href="../../scripts/removeuser.php?id=' . $user['id'] . '" 
                                           class="w3-button w3-orange w3-round w3-tiny">Remove</a>
                                    </td>';
                                    }
                                    echo '</tr>';
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="w3-container w3-padding-16 w3-center">
                    <a href="../../index.php" class="w3-button w3-light-grey w3-round-large">Return to Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

