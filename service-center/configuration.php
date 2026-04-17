<?php 
include '../config.php';
$admin = new Admin();

if(!isset($_SESSION['s_id'])) {
    echo "<script>
    alert('You are not logged in, please login to continue');
    window.location.href='./login.html';
    </script>";
} else {
    $s_id = $_SESSION['s_id'];
}