<?php

include_once "include/dbconfig.php";

if (isset($_GET['logout']) && $_GET['logout'] == "true") {
    $user->logout();
    $user->redirect('index.php');
}
