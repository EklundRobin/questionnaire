<?php
include_once "include/dbconfig.php";

if (!$user->is_loggedin()) {
    $user->redirect('index.php');
}

$uid = $_SESSION['user_session'];
$stmt = $con->prepare('SELECT * FROM users WHERE ID = :id');
$stmt->bindParam(':id', $uid);
$stmt->execute();
$userRow = $stmt->fetch(PDO::FETCH_ASSOC);

$page_title = "Questionnaire | Add questions";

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
    <?php include_once "include/navbar.php" ?>

    <div class="container">
        <h1 class="h2">Add new question</h1>
        <form action="updatecontent.php" method="post">

            <div class="form-floating mb-3">
                <input type="text" name="title" id="title" class="form-control" placeholder="Title">
                <label for="title">Title</label>
            </div>
            <div class="form-floating mb-3">
                <textarea name="desc" id="desc" class="form-control" placeholder="Description" style="height: 100px;"></textarea>
                <label for="desc">Description</label>
            </div>
            <input type="hidden" name="auid" value="<?php echo $userRow['ID'] ?>">
            <input type="hidden" name="author" value="<?php echo $userRow['user_name'] ?>">
            <button type="submit" class="btn btn-primary w-100" name="add-question">Submit</button>
        </form>
    </div>


</body>

</html>