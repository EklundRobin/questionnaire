<?php
include_once "include/dbconfig.php";

$uid = $_SESSION['user_session'];
$stmt = $con->prepare("SELECT * FROM users WHERE ID = :id");
$stmt->bindParam(':id', $uid);
$stmt->execute();
$userRow = $stmt->fetch(PDO::FETCH_ASSOC);

$page_title = "Questionnaire | Own Profile | " . $userRow['user_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title><?php echo $page_title ?></title>
</head>

<body class="bg-dark-subtle">
    <?php include_once "include/navbar.php"; ?>

    <div class="container d-flex mt-3">
        <!-- Short text -->
        <div>
            <h1 class="h2">Welcome to your profile</h1>
            <h5>Here you can edit the information linked with your account</h5>
        </div>
        <!-- Edit info form -->
        <div class="ms-auto">
            <form action="updatecontent.php" method="post">
                <div class="form-floating mb-2">
                    <input type="text" name="uname" id="uname" class="form-control" placeholder="Username" value="<?php echo $userRow['user_name'] ?>">
                    <label for="uname">Username</label>
                </div>
                <div class="form-floating mb-2">
                    <input type="email" name="umail" id="umail" class="form-control" placeholder="Email" value="<?php echo $userRow['user_mail'] ?>">
                    <label for="umail">Email</label>
                </div>
                <input type="hidden" name="ID" value="<?php echo $userRow['ID'] ?>">
                <button type="submit" name="update-user" class="btn btn-primary w-100">Update information</button>
            </form>
        </div>
    </div>
</body>

</html>