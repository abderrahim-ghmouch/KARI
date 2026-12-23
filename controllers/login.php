<?php
session_start();

include __DIR__ . "/../src/Database.php";
require "../src/User.php";

$email=$_POST["email"];
$password=$_POST["password"];
$logUser = new User(null,null,null,null,null);

$loggedInUser=$logUser->login($email,$password);


if ($loggedInUser) {
    $_SESSION['user_id'] = $loggedInUser['ID'];
    $_SESSION['role'] = $loggedInUser['roles'];
    if ($loggedInUser['roles'] == 'traveler') {
        header("Location: ../view/home.view.php");
        exit();
    } elseif ($loggedInUser['roles'] == 'host') {
        header("Location: ../view/host.dashboard.view.php");
        exit();
    } else {
        header("Location: ../view/home.view.php");
        exit();
    }
} else {
    header("Location: ../view/login.view.php");
    exit();
}