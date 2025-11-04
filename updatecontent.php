<?php

include_once "include/dbconfig.php";

function clean_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (isset($_POST['add-question'])) {
    $title = clean_input($_POST['title']);
    $desc = clean_input($_POST['desc']);
    $author_id = $_POST['auid'];
    $author = $_POST['author'];

    try {
        $stmt = $con->prepare("INSERT INTO questions (title, q_description, user_id, author) VALUES (:title, :descript, :auid, :author)");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam('descript', $desc);
        $stmt->bindParam(':auid', $author_id);
        $stmt->bindParam(':author', $author);
        $stmt->execute();
        $user->redirect('addquestion.php?added');
    } catch (PDOException $e) {
        echo "Error " . $e->getMessage();
    }
}

if (isset($_POST['edit-question'])) {
    $id = $_POST['id'];
    $title = clean_input($_POST['title']);
    $desc = clean_input($_POST['desc']);

    try {
        $stmt = $con->prepare("UPDATE questions SET title = :title, q_description = :descript WHERE ID = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':descript', $desc);
        $stmt->execute();
        $user->redirect('index.php?edited');
    } catch (PDOException $e) {
        echo "Error " . $e->getMessage();
    }
}

if (isset($_POST['delete-question'])) {
    $id = $_POST['ID'];

    try {
        $stmt = $con->prepare('DELETE FROM questions WHERE ID = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $user->redirect('index.php');
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

if (isset($_POST['update-user'])) {
    $id = $_POST['ID'];
    $uname = clean_input($_POST['uname']);
    $umail = clean_input($_POST['umail']);

    try {
        $stmt = $con->prepare("UPDATE users SET user_name = :uname, user_mail = :umail WHERE ID = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':uname', $uname);
        $stmt->bindParam(':umail', $umail);
        $stmt->execute();
        $user->redirect('profile.php');
    } catch (PDOException $e) {
        echo "Error " . $e->getMessage();
    }
}
