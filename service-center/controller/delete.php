<?php
include '../../config.php';
$admin = new Admin();

if (isset($_GET['se_id'])) {
    $se_id = $_GET['se_id'];
    $admin->cud("DELETE FROM `service` WHERE `se_id` = '$se_id'", "Deleted");
    echo "<script>alert('Service deleted successfully!'); window.location.href='../services.php';</script>";
} else {
    echo "<script>alert('Invalid request!'); window.location.href='../services.php';</script>";
}
?>