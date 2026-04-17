<?php include 'configuration.php';
?>
<!DOCTYPE html>
<html>

<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    .bookings-container {
        padding: 80px 0;
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    .section-title {
        margin-bottom: 40px;
        text-align: center;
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

    .section-title h2:after {
        content: '';
        width: 70px;
        height: 3px;
        background: #007bff;
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
    }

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
    <style>
    :root {
        --primary-color: #007bff;
        --secondary-color: #0069d9;
        --text-color: #333;
        --bg-color: #f8f9fa;
        --border-radius: 8px;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }

    .feedback-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        padding: 24px;
        margin-top: 20px;
    }

    .feedback-header {
        margin-bottom: 18px;
    }

    .feedback-header h4 {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 18px;
    }

    .feedback-header p {
        color: #666;
        font-size: 14px;
        margin: 0;
    }

    .feedback-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group label {
        font-weight: 500;
        font-size: 14px;
        color: #555;
    }

    .rating-stars {
        display: flex;
        gap: 12px;
        margin: 10px 0;
        justify-content: flex-start;
    }

    .star-icon {
        font-size: 28px;
        color: #ddd;
        cursor: pointer;
        transition: var(--transition);
    }

    .star-icon:hover {
        transform: scale(1.1);
    }

    .star-icon.active {
        color: #ffc107;
    }

    .feedback-form textarea {
        width: 100%;
        padding: 14px;
        border-radius: var(--border-radius);
        border: 1px solid #ddd;
        resize: vertical;
        min-height: 100px;
        font-size: 15px;
        transition: var(--transition);
        font-family: inherit;
    }

    .feedback-form textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
    }

    .feedback-form button[type="submit"] {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: var(--border-radius);
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        align-self: flex-start;
    }

    .feedback-form button[type="submit"]:hover {
        background-color: var(--secondary-color);
        transform: translateY(-2px);
    }

    .feedback-footer {
        text-align: left;
        margin-top: 12px;
        font-size: 13px;
        color: #777;
    }

    @media (max-width: 480px) {
        .rating-stars {
            justify-content: center;
        }

        .feedback-form button[type="submit"] {
            width: 100%;
        }
    }
    </style>
    <style>
    /* Feedback Cards Styles */
    .feedback-cards-container {
        margin: 60px 0;
    }

    .feedback-cards-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .feedback-cards-title h3 {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        position: relative;
        display: inline-block;
        margin-bottom: 15px;
    }

    .feedback-cards-title h3:after {
        content: '';
        width: 70px;
        height: 3px;
        background: #007bff;
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
    }

    .feedback-cards-title p {
        color: #666;
        font-size: 16px;
    }

    .feedback-cards-row {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        justify-content: center;
    }

    .feedback-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        padding: 25px;
        flex: 1;
        min-width: 250px;
        max-width: calc(25% - 25px);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .feedback-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .feedback-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .feedback-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        overflow: hidden;
        background-color: #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .feedback-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .feedback-avatar-initial {
        font-size: 24px;
        font-weight: 700;
        color: #007bff;
    }

    .feedback-user-info {
        flex: 1;
    }

    .feedback-username {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 4px;
    }

    .feedback-date {
        font-size: 14px;
        color: #777;
    }

    .feedback-stars {
        display: flex;
        margin-bottom: 15px;
    }

    .feedback-star {
        color: #ffc107;
        font-size: 16px;
        margin-right: 2px;
    }

    .feedback-text {
        color: #555;
        line-height: 1.6;
        flex: 1;
        margin-bottom: 15px;
    }

    .feedback-service {
        font-size: 14px;
        color: #007bff;
        font-weight: 500;
        padding: 6px 12px;
        background-color: rgba(0, 123, 255, 0.1);
        border-radius: 30px;
        display: inline-block;
        margin-top: auto;
    }

    /* No results message */
    .no-feedback-message {
        text-align: center;
        padding: 30px;
        background: #f8f9fa;
        border-radius: 10px;
        color: #666;
        font-size: 16px;
    }

    @media (max-width: 1200px) {
        .feedback-card {
            max-width: calc(33.33% - 25px);
        }
    }

    @media (max-width: 992px) {
        .feedback-card {
            max-width: calc(50% - 25px);
        }
    }

    @media (max-width: 768px) {
        .feedback-card {
            max-width: 100%;
        }
    }
    </style>

</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="feedback-cards-container">
        <div class="container">
            <div class="feedback-cards-title">
                <h3>What Our Customers Say</h3>
                <p>Read reviews from customers who used our services</p>
            </div>

            <div class="feedback-cards-row">
                <?php
            // Query to fetch ALL feedback data with related information
            $feedbacks = $admin->ret("
                SELECT 
                    f.rating, 
                    f.message, 
                    f.f_date, 
                    u.u_name, 
                    b.service
                FROM 
                    feedback f
                JOIN 
                    user u ON f.u_id = u.u_id
                JOIN 
                    booking b ON f.b_id = b.b_id
                ORDER BY 
                    f.f_date DESC
            ");
            
            $count = 0;
            
            // Check if we have feedback
            if ($feedbacks && $feedbacks->rowCount() > 0) {
                while ($feedback = $feedbacks->fetch(PDO::FETCH_ASSOC)) {
                    $count++;
                    // Get first character of user name for avatar
                    $initial = strtoupper(substr($feedback['u_name'], 0, 1));
                    // Format date
                    $date = date("F j, Y", strtotime($feedback['f_date']));
            ?>
                <div class="feedback-card">
                    <div class="feedback-card-header">
                        <div class="feedback-avatar">
                            <div class="feedback-avatar-initial"><?php echo $initial; ?></div>
                        </div>
                        <div class="feedback-user-info">
                            <h4 class="feedback-username"><?php echo htmlspecialchars($feedback['u_name']); ?></h4>
                            <div class="feedback-date"><?php echo $date; ?></div>
                        </div>
                    </div>
                    <div class="feedback-stars">
                        <?php
                    // Output stars based on rating
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $feedback['rating']) {
                            echo '<i class="fas fa-star feedback-star"></i>';
                        } elseif ($i - 0.5 <= $feedback['rating']) {
                            echo '<i class="fas fa-star-half-alt feedback-star"></i>';
                        } else {
                            echo '<i class="far fa-star feedback-star" style="color: #ddd;"></i>';
                        }
                    }
                    ?>
                    </div>
                    <p class="feedback-text"><?php echo htmlspecialchars($feedback['message']); ?></p>
                    <div class="feedback-service">
                        <i class="fas fa-laptop"></i> <?php echo htmlspecialchars($feedback['service']); ?>
                    </div>
                </div>
                <?php
                }
            } elseif ($count == 0) {
                // Show a message if no feedback exists
                echo '<div class="no-feedback-message">No customer feedback available yet.</div>';
            }
            ?>
            </div>
        </div>
    </div>
    <div class="bookings-container">
        <div class="container">
            <div class="section-title">
                <h2>User Feedback</h2>
                <p>Feedback & Suggestions</p>
            </div><?php
$bookings = $admin->ret("
SELECT *, feedback.f_id AS feedback_id, booking.b_id AS booking_id 
FROM `booking` 
LEFT JOIN `service_center` ON `booking`.`s_id` = `service_center`.`s_id` 
LEFT JOIN `feedback` ON `feedback`.`b_id` = `booking`.`b_id` 
WHERE `booking`.`u_id` = '$u_id' 
AND `booking`.`status` = 'delivered'
");


            while($booking = $bookings->fetch(PDO::FETCH_ASSOC)){
                // Skip this booking if feedback already exists
    if ($booking['feedback_id'] !== null) {
        continue;
    }
            ?>
            <!-- Service Requested Booking -->
            <div class="booking-card">
                <img src="service-center/controller/<?php echo $booking['s_photo']; ?>" class="card-image"
                    alt="City Central Service">
                <div class="card-content">
                    <div class="card-main">
                        <h3 class="service-name"><?php echo $booking['service']; ?></h3>
                        <div class="service-center">
                            <i class="fas fa-building"></i>
                            <span><?php echo $booking['s_name']; ?></span>
                        </div>
                        <div class="booking-details">
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-calendar-check"></i> Pickup Date</div>
                                <div class="detail-value"><?php echo date("F j, Y", strtotime($booking['date'])); ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-clock"></i> Pickup Time After</div>
                                <div class="detail-value"><?php echo date("g:i A", strtotime($booking['time'])); ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-map-marker-alt"></i> Location</div>
                                <div class="detail-value"><?php echo $booking['location']; ?></div>
                            </div>
                            <?php if($booking['delivery'] != null){ ?>
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-calendar-day"></i> Est. Delivery</div>
                                <div class="detail-value"><?php echo date("F j, Y", strtotime($booking['delivery'])); ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <p class="service-description"><?php echo $booking['message']; ?></p>
                        <?php if($booking['status'] == 'completed'){ ?>
                        <div class="card-actions">
                            <button class="btn-details" data-booking-id="<?php echo $booking['b_id']; ?>"
                                data-service="<?php echo $booking['service']; ?>"
                                data-center="<?php echo $booking['s_name']; ?>"
                                data-phone="<?php echo $booking['s_phonenumber']; ?>"
                                data-amount="<?php echo $booking['amount']; ?>">Payment</button>
                        </div>
                        <?php } ?>
                        <?php if($booking['status'] == 'delivered'){ ?>
                        <!-- Feedback Form -->
                        <form action="controller/add.php" method="POST" class="feedback-form">
                            <input type="hidden" name="b_id" value="<?php echo $booking['booking_id']; ?>">

                            <!-- Star Rating -->
                            <div class="rating-stars">
                                <input type="hidden" name="rating" id="rating-value" value="1">
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                <i class="fa-star fas star-icon" data-value="<?= $i ?>"></i>
                                <?php } ?>
                            </div>

                            <!-- Message Box -->
                            <textarea name="message" placeholder="Write your feedback here..." required></textarea>

                            <button type="submit" name="add-feedback">Submit Feedback</button>
                        </form>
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
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const stars = document.querySelectorAll(".star-icon");
        const ratingValue = document.getElementById("rating-value");

        stars.forEach(star => {
            star.addEventListener("click", function() {
                let value = parseInt(this.getAttribute("data-value"));
                ratingValue.value = value;

                stars.forEach(s => {
                    s.classList.remove("active");
                    if (parseInt(s.getAttribute("data-value")) <= value) {
                        s.classList.add("active");
                    }
                });
            });
        });

        // Set initial 1 star active
        stars[0].classList.add("active");
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Add subtle animation to the cards when they come into view
        const feedbackCards = document.querySelectorAll('.feedback-card');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        feedbackCards.forEach(card => {
            card.style.opacity = 0;
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
    </script>
    <?php include 'footer.php'; ?>
</body>

</html>