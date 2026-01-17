<?php include'initialize.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login/Logout in Php</title>


    <link rel="stylesheet" href="style.css">


</head>
<body>
    <div align="center">
        <h4>Welcome!</h4>
        <?php

        if(isset($_SESSION['alet_message'])) {
            echo'<div align="center"><i>'.$_SESSION['alet_message'].'
            </i>
            </b>
            </div>';
            unset($_SESSION['alet_message']);
        }
        ?>
        <br>
        <?php if(isset($_SESSION['is_login'])): ?>

            <h3>Congratulations! You are now login. Click <a href="logout.php">here</a> to logout.</h3>

            <?php else: ?>
                <table border="1"width="20%>
                <tr>
                    <td align="center"><a href="login.php">Login</a></td>
            </tr>
            <tr>
                <td align="center"><a href="register.php">Register</a></td>
            </tr>
            </table>

            <br><br>

            <?php endif; ?>
            </div>

            </body>
            </html>
            