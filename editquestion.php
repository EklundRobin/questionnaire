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
        <a href="index.php" class="btn btn-primary">Back to list</a>
        <h1 class="h2">Edit question</h1>
        <div class="form-floating mb-3">
            <input type="text" id="cb" class="form-control" value="<?php echo $questRow['author'] ?>" disabled placeholder="Created By">
            <label for="cb">Created By:</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" id="cat" class="form-control" value="<?php echo $questRow['creation_date'] ?>" disabled placeholder="Created By">
            <label for="cat">Created At:</label>
        </div>

        <form action="updatecontent.php" method="post" class="mb-3">
            <div class="form-floating mb-3">
                <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="<?php echo $questRow['title'] ?>">
                <label for="title">Title</label>
            </div>
            <div class="form-floating mb-3">
                <textarea name="desc" id="desc" class="form-control" placeholder="Description" style="height: 100px;"><?php echo $questRow['q_description'] ?></textarea>
                <label for="desc">Description</label>
            </div>
            <input type="hidden" name="id" value="<?php echo $questRow['ID'] ?>">
            <button type="submit" class="btn btn-warning w-100" name="edit-question">Edit Question</button>
        </form>
        <form action="updatecontent.php" method="POST" class="mt-5">
            <a href="deletequestion.php?id=<?php echo $questRow['ID'] ?>" type="submit" class="btn btn-danger w-100">Delete Question</a>
        </form>
    </div>


</body>

</html>