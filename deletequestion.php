<?php
include_once "include/dbconfig.php";

if (!$user->is_loggedin()) {
    $user->redirect('login.php');
}

if (isset($_GET['id'])) {
    $qid = $_GET['id'];
    $stmt = $con->prepare("SELECT * FROM questions WHERE ID = :qid");
    $stmt->bindParam(':qid', $qid);
    $stmt->execute();
    $questRow = $stmt->fetch(PDO::FETCH_ASSOC);
}

$page_title = "Questionnaire | Edit question = " . $questRow['title'];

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

    <div class="container mt-2">
        <h1 class="h2">Delete this question?</h1>

        <form action="updatecontent.php" method="post">
            <div class="form-floating mb-2">
                <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="<?php echo $questRow['title'] ?>" disabled>
                <label for="title">Title</label>
            </div>
            <div class="form-floating mb-2">
                <textarea name="desc" id="desc" class="form-control" placeholder="Description" style="height: 100px;" disabled><?php echo $questRow['q_description'] ?></textarea>
                <label for="desc">Description</label>
            </div>
            <a href="index.php" class="btn btn-primary w-100 mb-5">Cancel</a>
            <input type="hidden" name="ID" value="<?php echo $questRow['ID'] ?>">
            <button type="submit" name="delete-question" class="btn btn-danger w-100">Yes, delete this question</button>
        </form>
    </div>
</body>

</html>