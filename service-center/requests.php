<?php include 'configuration.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">



    <style>
    .bookings-container {
        padding: 50px 0;
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    .section-title {
        margin-bottom: 40px;
        margin-left: 20px;
        text-align: start;
        position: relative;
    }

    .section-title h2 {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        position: relative;
        display: inline-block;
        margin-bottom: 15px;
    }

    /* .section-title h2:after {
        content: '';
        width: 70px;
        height: 3px;
        background: #007bff;
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
    } */

    .booking-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 25px;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: row;
    }

    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .card-image {
        width: 220px;
        min-width: 220px;
        object-fit: cover;
        height: 100%;
    }

    .card-content {
        padding: 25px;
        flex-grow: 1;
        display: flex;
    }

    .card-main {
        flex-grow: 1;
    }

    .card-status {
        min-width: 180px;
        border-left: 1px solid #eee;
        padding-left: 25px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .service-name {
        font-size: 22px;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }

    .service-center {
        font-size: 16px;
        color: #666;
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .service-center i {
        color: #007bff;
        margin-right: 8px;
    }

    .booking-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 15px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
    }

    .detail-label {
        font-size: 13px;
        color: #999;
        margin-bottom: 3px;
    }

    .detail-value {
        font-size: 15px;
        color: #333;
        font-weight: 500;
    }

    .service-description {
        color: #666;
        margin-top: 15px;
        line-height: 1.6;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        text-align: center;
        margin-bottom: 15px;
        min-width: 160px;
    }

    .status-requested {
        background-color: #e6f7ff;
        color: #0099ff;
    }

    .status-accepted {
        background-color: #fff7e6;
        color: #fa8c16;
    }

    .status-picked {
        background-color: #f6ffed;
        color: #52c41a;
    }

    .status-completed {
        background-color: #e6fffb;
        color: #13c2c2;
    }

    .status-delivered {
        background-color: #f9f0ff;
        color: #722ed1;
    }

    .status-icon {
        font-size: 36px;
        margin-bottom: 15px;
    }

    .card-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 15px;
    }

    .btn-details {
        background-color: transparent;
        color: #007bff;
        border: 1px solid #007bff;
        border-radius: 5px;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-details:hover {
        background-color: #007bff;
        color: #fff;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        overflow: auto;
    }

    .modal-content {
        background-color: #fff;
        margin: 80px auto;
        max-width: 600px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: modalFadeIn 0.3s;
        overflow: hidden;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        padding: 20px 25px;
        background-color: #007bff;
        color: #fff;
        position: relative;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 600;
        margin: 0;
    }

    .close-modal {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 24px;
        color: #fff;
        cursor: pointer;
        transition: all 0.2s;
    }

    .close-modal:hover {
        transform: scale(1.2);
    }

    .modal-body {
        padding: 25px;
    }

    .modal-info-item {
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .modal-info-label {
        font-size: 14px;
        color: #999;
        margin-bottom: 5px;
    }

    .modal-info-value {
        font-size: 16px;
        color: #333;
        font-weight: 500;
    }

    .payment-options {
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid #eee;
    }

    .payment-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
    }

    .radio-container {
        display: flex;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .radio-option {
        display: flex;
        align-items: center;
        margin-right: 30px;
        cursor: pointer;
        margin-bottom: 10px;
    }

    .radio-option input[type="radio"] {
        margin-right: 10px;
    }

    .transaction-group {
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    .transaction-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 15px;
        transition: border-color 0.3s;
    }

    .transaction-input:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    }

    .modal-footer {
        padding: 20px 25px;
        background-color: #f8f9fa;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: flex-end;
    }

    .btn-submit {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background-color: #0069d9;
    }

    .btn-cancel {
        background-color: #f8f9fa;
        color: #666;
        border: 1px solid #ddd;
        padding: 10px 25px;
        border-radius: 5px;
        font-weight: 600;
        cursor: pointer;
        margin-right: 15px;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: #e9ecef;
    }

    @media (max-width: 992px) {
        .booking-card {
            flex-direction: column;
        }

        .card-image {
            width: 100%;
            height: 200px;
        }

        .card-content {
            flex-direction: column;
        }

        .card-status {
            border-left: none;
            border-top: 1px solid #eee;
            padding-left: 0;
            padding-top: 20px;
            margin-top: 20px;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }

        .status-badge {
            margin-bottom: 0;
        }

        .modal-content {
            margin: 60px 20px;
        }
    }

    @media (max-width: 768px) {
        .booking-details {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <?php include 'sidebar.php'; ?>
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <?php include 'navbar.php'; ?>
            <div class="container-fluid">
                <div class="containter-fluid">
                    <div class="section-title">
                        <h2>Service Requests</h2>
                        <!-- <p>Track and manage your service requests</p> -->
                    </div>
                    <?php $bookings = $admin->ret("SELECT * FROM booking WHERE `s_id` = '$s_id' ORDER BY b_id DESC");
                    while($booking = $bookings->fetch(PDO::FETCH_ASSOC)){ 
                        $users = $admin->ret("SELECT * FROM user WHERE `u_id` = '".$booking['u_id']."'");
                        $user =  $users->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <!-- Service Requested Booking -->
                    <div class="booking-card" style="margin: 20px">
                        <div class="card-content">
                            <div class="card-main">
                                <h3 class="service-name"><?php echo $user['u_name']  ?></h3>
                                <div class="service-center">
                                    <i class="fas fa-building"></i>
                                    <span><?php echo $booking['service']; ?></span>
                                </div>
                                <div class="booking-details">
                                    <div class="detail-item">
                                        <div class="detail-label"><i class="fas fa-calendar-check"></i> Pickup Date
                                        </div>
                                        <div class="detail-value">
                                            <?php echo date("F j, Y", strtotime($booking['date'])); ?>
                                        </div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label"><i class="fas fa-clock"></i> Pickup Time After</div>
                                        <div class="detail-value">
                                            <?php echo date("g:i A", strtotime($booking['time'])); ?>
                                        </div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label"><i class="fas fa-map-marker-alt"></i> Location</div>
                                        <div class="detail-value"><?php echo $booking['location']; ?></div>
                                    </div>
                                    <?php if($booking['delivery']!=null){ ?>
                                    <div class="detail-item">
                                        <div class="detail-label"><i class="fas fa-calendar-day"></i> Est. Delivery
                                        </div>
                                        <div class="detail-value"> <?php echo date("F j, Y", strtotime($booking['delivery'])); ?></div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <p class="service-description"><?php echo $booking['message']; ?></p>
                                <?php if($booking['status'] == 'new'){ ?>
                                <form action="controller/update.php" method="post">
                                    <div class="form-group">
                                        <input type="hidden" name="b_id" value="<?php echo $booking['b_id'] ?>">
                                        <label class="form-label" for="booking-date">Estimated Date</label>
                                        <input type="text" id="booking-date" name="date" required class="form-control"
                                            placeholder="Select a date">
                                    </div>
                                    <div class="card-actions">
                                        <button class="btn-details" type="submit"
                                            name="add-estimated-date">Accept</button>
                                    </div>
                                </form>

                                <?php } else if($booking['status'] == 'accepted'){ ?>
                                <div class="card-actions">
                                    <a href="controller/update.php?b_id=<?php echo $booking['b_id']; ?>&status=picked"
                                        class="btn-details">Pickup</a>
                                </div>
                                <?php } else if($booking['status'] == 'picked'){ ?>
                                <form action="controller/update.php" method="post">
                                    <div class="form-group">
                                        <input type="hidden" name="b_id" value="<?php echo $booking['b_id'] ?>">
                                        <label class="form-label" for="amount">Service Amount</label>
                                        <input type="number" id="amount" name="amount" required class="form-control"
                                            placeholder="Enter the amount">
                                    </div>
                                    <div class="card-actions">
                                        <button class="btn-details" type="submit"
                                            name="add-service-amount">Completed</button>
                                    </div>
                                </form>
                                <?php } else if($booking['status'] == 'payment'){ ?>
                                <div class="col d-flex justify-content-between align-items-end">

                                    <div class="card-actions">
                                        <div class="form-group" style="margin-right: 12px;">
                                            <label for="method" class="form-label">Payment method</label>
                                            <input type="text" id="method"
                                                value="<?php echo $booking['method'] == 'pay' ? 'Online' : 'Cash on Delivery' ?>"
                                                class="form-control" readonly>
                                        </div>
                                        <?php if($booking['method'] == 'pay'){ ?>
                                        <div class="form-group">
                                            <label for="transaction" class="form-label">Transaction Id</label>
                                            <input type="text" id="transaction"
                                                value="<?php echo $booking['transaction'] ?>" class="form-control"
                                                readonly>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <div class="form-group">
                                        <a href="controller/update.php?b_id=<?php echo $booking['b_id']; ?>&payment=payment"
                                            class="btn-details">Deliver</a>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                            <?php if($booking['status'] == 'new'){ ?>
                            <div class="card-status">
                                <i class="fas fa-clipboard-list status-icon" style="color: #0099ff;"></i>
                                <div class="status-badge status-requested">Service Requested</div>
                            </div>
                            <?php } else if($booking['status'] == 'accepted'){ ?>
                            <div class="card-status">
                                <i class="fas fa-thumbs-up status-icon" style="color: #fa8c16;"></i>
                                <div class="status-badge status-accepted">Service Accepted</div>
                            </div>
                            <?php } else if($booking['status'] == 'picked'){ ?>
                            <div class="card-status">
                                <i class="fas fa-truck-pickup status-icon" style="color: #52c41a;"></i>
                                <div class="status-badge status-picked">Service Picked Up</div>
                            </div>
                            <?php } else if($booking['status'] == 'completed' || $booking['status'] == 'payment'){ ?>
                            <div class="card-status">
                                <i class="fas fa-check-circle status-icon" style="color: #13c2c2;"></i>
                                <div class="status-badge status-completed">Service Completed</div>
                            </div>
                            <?php } else if($booking['status'] == 'delivered'){ ?>
                            <div class="card-status">
                                <i class="fas fa-hand-holding-box status-icon" style="color: #722ed1;"></i>
                                <div class="status-badge status-delivered">Service Delivered</div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <?php } ?>




                </div>



                <?php include 'footer.php'; ?>
            </div>



        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
    // Initialize Flatpickr with minimum date set to tomorrow
    document.addEventListener('DOMContentLoaded', function() {
        // Get tomorrow's date
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);

        // Initialize flatpickr
        flatpickr("#booking-date", {
            minDate: tomorrow,
            dateFormat: "Y-m-d",
            disableMobile: "true",
            altInput: true,
            altFormat: "F j, Y",
            theme: "light",
            locale: {
                firstDayOfWeek: 1
            }
        });
    });
    </script>

    <?php include 'script.php'; ?>
</body>

</html>