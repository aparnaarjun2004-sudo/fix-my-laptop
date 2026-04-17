<?php 
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])){
    echo "<script>
        window.location.href = 'login.html';
    </script>";
} else {
    $u_id = $_SESSION['u_id'];
}