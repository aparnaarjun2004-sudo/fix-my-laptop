<?php
include '../../config.php';
$admin = new Admin();

if (isset($_POST['sign-up'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $place = $_POST['place'];
    $number = $_POST['number'];
    $password = md5($_POST['password']);
    $confirm_password = md5($_POST['confirm_password']);

    $photo = "upload/" . basename($_FILES['photo']['name']);
    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);

    if ($password != $confirm_password) {
        echo "<script>
        alert('Password Mismatch, Try again... ');
        window.location.href='../register.html';
        </script>";
    } else {
        $check_email = $admin->ret("SELECT * FROM `service_center` WHERE `s_email` = '$email'");
        $chech_email_count = $check_email->rowCount();
        if ($chech_email_count > 0) {
            echo "<script>
            alert('Email already exists, Try with different email.');
            window.location.href='../register.html';
            </script>";
        } else {
            if ($photo == 'upload/') {
                $admin->cud("INSERT INTO `service_center` (`s_name`,`s_email`,`s_password`,`s_place`,`s_phonenumber`) VALUES ('$name','$email','$password','$place','$number') ", "inserted");
                echo "<script>
                alert('Signed up Successfully');
                window.location.href='../login.html'
                </script>";
            } else {
                $admin->cud("INSERT INTO `service_center` (`s_name`,`s_email`,`s_password`,`s_place`,`s_phonenumber`,`s_photo`) VALUES ('$name','$email','$password','$place','$number','$photo') ", "inserted");
                echo "<script>
                alert('Signed up Successfully');
                window.location.href='../login.html'
                </script>";
            }
        }
    }
}

if (isset($_POST['sign-in'])) {
    $s_email = $_POST['email'];
    $s_password = md5($_POST['password']);

    $check_service_center = $admin->ret("SELECT * FROM `service_center` WHERE `s_email`='$s_email' AND `s_password`='$s_password' ");
    $check_service_center_row = $check_service_center->fetch(PDO::FETCH_ASSOC);
    $check_service_center_count = $check_service_center->rowCount();
    echo $check_service_center_count;


    if ($check_service_center_count > 0) {
        if($check_service_center_row['s_status'] == 'new') {
            echo "<script>
            alert('Your account is not activated yet, please contact admin');
            window.location.href='../login.html';
            </script>";
        } else if($check_service_center_row['s_status'] == 'rejected') {
            echo "<script>
            alert('Admoin rejected your account, please contact admin');
            window.location.href='../login.html';
            </script>
            ";
        } else {
            $_SESSION['s_id'] = $check_service_center_row['s_id'];
            echo "<script>
            alert('Login successful');
            window.location.href='../index.php';
            </script>
            ";
        }
     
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
    unset($_SESSION['s_id']);
    header('Location:../login.html');
}