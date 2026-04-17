<?php 
include '../config.php';
$admin = new Admin();
$u_id = $_SESSION['u_id'];

if(isset($_POST['book-service'])) {
    $service = $_POST['service'];
    $date = $_POST['date'];
    $message = $_POST['message'];
    $s_id = $_POST['s_id'];
    $time = $_POST['time'];
    $location = $_POST['location'];
    
    $admin->cud("INSERT INTO `booking`(`service`,`date`,`message`,`time`,`location`,`s_id`,`u_id`)
     VALUES ('$service','$date','$message','$time','$location','$s_id','$u_id')","booked");
    echo "<script>alert('Service Booked Successfully');
    window.location.href = '../bookings.php';
    </script>";
}

if(isset($_POST['add-payment'])){
    $payment = $_POST['payment'];
    $b_id = $_POST['b_id'];
    if($payment == 'pay'){
        $transaction = $_POST['transactionId'];
        $admin->cud("UPDATE `booking` SET `method`='$payment', `transaction`='$transaction', `status` = 'payment' WHERE `b_id` = '$b_id'","updated");
    } else if ($payment == 'cod'){
        $admin->cud("UPDATE `booking` SET `method`='$payment', `status` = 'payment' WHERE `b_id` = '$b_id'","updated");

    }
    echo "<script>alert('Payment Added Successfully');
    window.location.href = '../bookings.php';
    </script>";
}

if(isset($_POST['add-feedback'])){
    $b_id = $_POST['b_id'];
    $feedback = $_POST['message'];
    $rating = $_POST['rating'];
    $date = date('Y-m-d');
    $admin->cud("INSERT INTO `feedback`(`b_id`,`message`,`rating`,`u_id`,`f_date`) VALUES ('$b_id','$feedback','$rating','$u_id','$date')","added");
    echo "<script>alert('Feedback Added Successfully');
    window.location.href = '../feedback.php';
    </script>";
}