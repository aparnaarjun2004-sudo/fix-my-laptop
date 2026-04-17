<?php
include '../../config.php';
$admin = new Admin();

if(isset($_GET['action']) && isset($_GET['s_id'])) {
    $action = $_GET['action'];
    $s_id = $_GET['s_id'];
    
    if($action == 'accept') {
        $query = "UPDATE service_center SET s_status = 'accepted' WHERE s_id = '$s_id'";
    } else if($action == 'reject') {
        $query = "UPDATE service_center SET s_status = 'rejected' WHERE s_id = '$s_id'";
    }
    
    $admin->cud($query, "updated");
    echo "<script>
    alert('Updated Successfully');
    window.location.href='../service-center.php';
    </script>";
}