<?php 
include '../config.php';
$admin = new Admin();

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {
        echo "<script>
        alert('Password Mismatch, Try again... ');
        window.location.href='../register.html';
        </script>";
    } else {
        $check_email = $admin->ret("SELECT * FROM `user` WHERE `u_email` = '$email'");
        $check_email_count = $check_email->rowCount();
        if ($check_email_count > 0) {
            echo "<script>
            alert('Email already exists, Try with different email.');
            window.location.href='../register.html';
            </script>";
        } else {
            $signedup = $admin->rcud("INSERT INTO `user` (`u_name`,`u_email`,`u_phonenumber`,`u_password`) VALUES ('$name','$email','$phone','$password') ");
            if ($signedup) {
                echo "<script>
                alert('Signed up Succefully');
                window.location.href='../login.html'
                </script>";
            }
        }
    }
    
}

if (isset($_POST['sign-in'])) {
    $u_email = $_POST['email'];
    $u_password = $_POST['password'];

    $check = $admin->ret("SELECT * FROM `user` WHERE `u_email`='$u_email' AND `u_password`='$u_password' ");
    $check_row = $check->fetch(PDO::FETCH_ASSOC);
    $check_count = $check->rowCount();


    if ($check_count > 0) {
        $_SESSION['u_id'] = $check_row['u_id'];
        echo "<script>
        alert('Login successful');
        window.location.href='../index.php';
        </script>
        ";
    } else {
        echo "<script>
        alert('Invalid Email or Password, Try again');
        window.location.href='../login.html';
        </script>
        ";
    }
} else {
    echo "
    <script>
    alert('Error occured, Try again');
    window.location.href='../login.html';
    </script>
    ";
}

if (isset($_GET["logout"])) {
    unset($_SESSION['u_id']);
    header('Location:../login.html');
}