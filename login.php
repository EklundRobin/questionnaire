<?php

include_once "include/dbconfig.php";

// Is the user already logged in?
if ($user->is_loggedin() != "") {
    $user->redirect("index.php");
}

if (isset($_POST['btn-login'])) {
    $uname = $_POST['uname_email'];
    $umail = $_POST['uname_email'];
    $upass = $_POST['upass'];

    if ($user->login($uname, $umail, $upass)) {
        $user->redirect("index.php");
    } else {
        $error = "Wrong details!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>Questionnaire | Login</title>
</head>

<body class="bg-dark-subtle">
    <?php include_once "include/navbar.php"; ?>

    <div class="container">
        <?php if (isset($_GET['usercreated'])) {
        ?>
            <div class="alert alert-info">Your account has been created! Please login to access the site</div>
        <?php } ?>
        <h1 class="h3 mb-3 fw-normal">Login</h1>
        <!-- If an error occureded, display it below -->
        <?php
        if (isset($error)) {
        ?>
            <div class="alert alert-danger text-center" role="alert">
                <p class="fw-bold"><?php echo $error ?></p>
            </div>
        <?php } ?>
        <form method="post">
            <div class="form-floating mb-2">
                <input type="text" name="uname_email" id="unom" class="form-control" required autofocus placeholder="Username or Email">
                <label for="unom">Username or Email</label>
            </div>
            <div class="form-floating mb-2">
                <input type="password" name="upass" id="upass" class="form-control" required placeholder="Password">
                <label for="upass">Password</label>
            </div>
            <button type="submit" name="btn-login" class="btn btn-primary w-100">Login</button>
        </form>
        <p>Dont have an account? <a href="register.php">Sign up here!</a></p>
    </div>

</body>

</html>