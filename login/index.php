<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TAGS Login</title>
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="css/login.css"/>

</head>

<body>

<div class="container">
        <div class="row">
        <div class="col-md-4 col-md-offset-4">
                <div class="well">
                <h3 class="text-primary text-center">TAGS Login and Registration</h3>
                <hr>

                <?php if(isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message']['alert'] ?>">
                        <?php echo $_SESSION['message']['text'] ?>
                </div>
                <?php endif; unset($_SESSION['message']); ?>

                <form action="login_query.php" method="POST">
                        <h4 class="text-success">Login here...</h4>
                <hr>

                <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username" required>
                </div>
                <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" required>
                </div>

                <button class="btn btn-primary btn-block" name="login">
                        Login
                </button>

                <div class="text-center">
                        <a href="registration.php">Registration</a>
                </div>
                </form>
        </div>

        </div>
        </div>
</div>

</body>
</html>