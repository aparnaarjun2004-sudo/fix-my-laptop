<?php
include '../../config.php';
$admin = new Admin();

if (isset($_POST['sign-up'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $confirm_password = md5($_POST['confirm_password']);

    if ($password != $confirm_password) {
        echo "<script>
        alert('Password Mismatch, Try again... ');
        window.location.href='../register.html';
        </script>";
    } else {
        $check_email = $admin->ret("SELECT * FROM `admin` WHERE `a_email` = '$email'");
        $chech_email_count = $check_email->rowCount();
        if ($chech_email_count > 0) {
            echo "<script>
            alert('Email already exists, Try with different email.');
            window.location.href='../register.html';
            </script>";
        } else {
            $signedup = $admin->rcud("INSERT INTO `admin` (`a_name`,`a_email`,`a_password`) VALUES ('$name','$email','$password') ");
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
    $a_email = $_POST['email'];
    $a_password = md5($_POST['password']);

    $check_admin = $admin->ret("SELECT * FROM `admin` WHERE `a_email`='$a_email' AND `a_password`='$a_password' ");
    $check_admin_row = $check_admin->fetch(PDO::FETCH_ASSOC);
    $check_admin_count = $check_admin->rowCount();


    if ($check_admin_count > 0) {
        $_SESSION['a_id'] = $check_admin_row['a_id'];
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
    unset($_SESSION['a_id']);
    header('Location:../login.html');
}