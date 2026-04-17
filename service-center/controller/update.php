<?php
include '../../config.php';
$admin = new Admin();


if(isset($_POST['add-estimated-date'])){
    $b_id = $_POST['b_id'];
    $date = $_POST['date'];
    $admin->cud("UPDATE `booking` SET `delivery`='$date', `status` = 'accepted' WHERE `b_id` = '$b_id'","updated");
    echo "<script>window.location.href='../requests.php';</script>";
}

if(isset($_POST['add-service-amount'])){
    $b_id = $_POST['b_id'];
    $amount = $_POST['amount'];
    $admin->cud("UPDATE `booking` SET `amount`='$amount', `status` = 'completed' WHERE `b_id` = '$b_id'","updated");
    echo "<script>window.location.href='../requests.php';</script>";

}

if(isset($_GET['b_id']) && isset($_GET['status'])){
    $b_id = $_GET['b_id'];
    $status = $_GET['status'];

    $admin->cud("UPDATE `booking` SET `status`='$status' WHERE `b_id` = '$b_id'","updated");
    echo "<script>window.location.href='../requests.php';</script>";

}

if(isset($_GET['b_id']) && isset($_GET['payment'])){
    $b_id = $_GET['b_id'];
    echo $b_id;
    $admin->cud("UPDATE `booking` SET `status`='delivered' WHERE `b_id` = '$b_id'","updated");
    echo "<script>window.location.href='../requests.php';</script>";

}