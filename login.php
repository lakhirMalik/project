<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Login Form</title>
</head>
<!-- <header> -->
        <!-- <a href="index.php">Back</a> -->
    <!-- </header> -->
<body class="login">
    <center>
    <div class="form_deg">
        <form action="login_check.php" method="POST">
        <h4>
            <?php
            error_reporting(0);
            session_start();
            session_destroy();
            echo $_SESSION['loginMessage'];
            ?>
        </h4>    
        <div>
                <label class="label_deg" for="username">Username</label>
                <input type="text" name="username">
            </div>

            <div>
                <label class="label_deg" for="password">Password</label>
                <input type="password" name="password">
            </div>

            <div>
                <input class="bt"type="submit" name="submit" value="Login">
            </div>
        </form>
    </div>
    </center>
</body>
</html>
