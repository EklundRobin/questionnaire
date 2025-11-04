<?php
include_once "include/dbconfig.php";

$page_title = "Questionnaire | Home";

$stmt = $con->prepare("SELECT * FROM questions");
$stmt->execute();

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

    <div class="container mt-3">
        <?php while ($questRow = $stmt->fetch()) { ?>
            <div class="accordion" id="question<?php echo $questRow['ID'] ?>">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $questRow['ID'] ?>" aria-expanded="false" aria-controls="collapse<?php echo $questRow['ID'] ?>">
                            <?php echo $questRow['title'] ?>
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse" id="collapse<?php echo $questRow['ID'] ?>" data-bs-parent="#question<?php echo $questRow['ID'] ?>">
                        <div class="accordion-body">
                            <?php echo $questRow['q_description'] ?>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p>Created By: <?php echo $questRow['author'] ?> | <?php echo $questRow['creation_date'] ?></p>

                                </div>
                                <?php if ($user->is_loggedin()) { ?>
                                    <div>
                                        <a href="editquestion.php?id=<?php echo $questRow['ID'] ?>" class="btn btn-warning">Edit</a>

                                        <a href="deletequestion.php?id=<?php echo $questRow['ID'] ?>" class="btn btn-danger">Delete</a>
                                    </div>
                                <?php } ?>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>