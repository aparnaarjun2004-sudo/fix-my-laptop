<?php 
include '../config.php';
$admin = new Admin();

if(!isset($_SESSION['a_id'])) {
    echo "<script>
    alert('You are not logged in, please login to continue');
    window.location.href='./login.html';
    </script>";
} else {
    $a_id = $_SESSION['a_id'];
}