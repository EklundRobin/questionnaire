<?php

include_once "include/dbconfig.php";

if (isset($_POST['btn-register'])) {
    $uname = trim($_POST['uname']);
    $umail = trim($_POST['umail']);
    $upass = trim($_POST['upass']);

    if ($uname == "") {
        $error = "Please provide a username";
    } else if ($umail == "") {
        $error = "Please provide an email address";
    } else if (!filter_var($umail, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address";
    } else if ($upass == "") {
        $error = "Please provide a password";
    } else if (strlen($upass) < 8) {
        $error = "Password must be equal to or longer than 8 characters";
    } else {
        try {
            $stmt = $con->prepare("SELECT user_mail FROM users WHERE user_mail = :umail");
            $stmt->execute(array(":umail" => $umail));
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row['user_mail'] == $umail) {
                $error = "Email is already in use!";
            } else {
                if ($user->register($uname, $umail, $upass)) {
                    $user->redirect("login.php?user_registered");
                }
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>Questionnaire | Sign up</title>
</head>

<body class="bg-dark-subtle">
    <?php include_once "include/navbar.php"; ?>

    <div class="container">
        <h1 class="h3 mb-3 fw-normal">Please Enter Details</h1>
        <form method="post">
            <div class="form-floating mb-2">
                <input type="text" name="uname" id="uname" class="form-control" placeholder="Username" required autofocus>
                <label for="uname">Username</label>
            </div>
            <div class="form-floating mb-2">
                <input type="email" name="umail" id="umail" class="form-control" placeholder="Email" required>
                <label for="umail">Email</label>
            </div>
            <div class="form-floating">
                <input type="password" name="upass" id="upass" class="form-control" placeholder="Password" required>
                <label for="upass">Password</label>
            </div>
            <div class="form-check text-start my-3">
                <input type="checkbox" id="tnc" class="form-check-input" required>
                <label for="tnc">I Accept the Terms and Conditions</label>
            </div>
            <button type="submit" name="btn-register" class="btn btn-primary w-100">Sign up</button>
        </form>
    </div>
</body>

</html>