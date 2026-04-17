<?php
include '../../config.php';
$admin = new Admin();

if (isset($_POST['add-service'])) {
    $name = $_POST['service'];
    $s_id = $_POST['s_id'];

    $admin->cud("INSERT INTO `service` (`s_id`, `se_name`) VALUES ('$s_id', '$name')","inserted");
    echo "<script>
    alert('Service added successfully');
    window.location.href='../services.php';
    </script>";
}

if(isset($_POST['add-estimated-date'])){
    $b_id = $_POST['b_id'];
    $date = $_POST['date'];
    $admin->cud("UPDATE `booking` SET `delivery`='$date', `status` = 'accepted' WHERE `b_id` = '$b_id'","updated");
}