<?php include 'configuration.php';
$s_id = $_GET['s_id'];
$service_center_table = $admin->ret("SELECT * FROM service_center WHERE s_id = '$s_id'");
$service_center = $service_center_table->fetch(PDO::FETCH_ASSOC);
$s_id = $service_center['s_id'];

?>
<!DOCTYPE html>
<html>

<head>
    <?php include 'head.php'; ?>
    <!-- Include Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    .detail-page {
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    .breadcrumb-section {
        background-color: #007bff;
        padding: 15px 0;
    }

    .breadcrumb {
        background: transparent;
        margin-bottom: 0;
    }

    .breadcrumb-item,
    .breadcrumb-item a {
        color: #fff;
        font-weight: 500;
    }

    .breadcrumb-item.active {
        color: rgba(255, 255, 255, 0.8);
    }

    .breadcrumb-item+.breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.6);
    }

    .center-header {
        background-color: #fff;
        padding: 30px 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
    }

    .center-title {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }

    .center-meta {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .center-meta-item {
        margin-right: 25px;
        display: flex;
        align-items: center;
        color: #666;
    }

    .center-meta-item i {
        color: #007bff;
        margin-right: 10px;
        font-size: 18px;
    }

    .center-rating {
        display: flex;
        align-items: center;
    }

    .center-rating i {
        color: #ffc107;
        margin-right: 2px;
    }

    .center-rating span {
        margin-left: 10px;
        color: #666;
    }

    .center-image {
        width: 100%;
        height: 600px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .center-section {
        background-color: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }

    .section-heading {
        position: relative;
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .features-list {
        list-style: none;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .features-list li {
        display: flex;
        align-items: center;
    }

    .features-list i {
        color: #28a745;
        margin-right: 10px;
        font-size: 18px;
    }

    .working-hours {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .working-day {
        font-weight: 600;
        color: #333;
    }

    .working-time {
        color: #666;
    }

    .team-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .team-card {
        text-align: center;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .team-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 15px;
        border: 5px solid #f8f9fa;
    }

    .team-name {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    .team-position {
        color: #007bff;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .booking-section {
        background-color: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
        display: block;
    }

    .form-control {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 12px 15px;
        width: 100%;
        font-size: 16px;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }

    .btn-book {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-book:hover {
        background-color: #0069d9;
        transform: scale(1.05);
    }

    .map-container {
        height: 400px;
        border-radius: 10px;
        overflow: hidden;
    }

    @media (max-width: 992px) {

        .features-list,
        .team-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .team-cards {
            grid-template-columns: 1fr;
        }

        .features-list {
            grid-template-columns: 1fr;
        }
    }

    .flatpickr-input {
        background-color: #fff;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="detail-page" style="padding-top: 80px;">
        <!-- Breadcrumb -->
        <div class="breadcrumb-section">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="service-centers.php">Service Centers</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $service_center['s_name']; ?>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Center Header -->
        <div class="center-header">
            <div class="container">
                <h1 class="center-title"><?php echo $service_center['s_name']; ?></h1>
                <div class="center-meta">
                    <div class="center-meta-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>+91 <?php echo $service_center['s_phonenumber']; ?></span>
                    </div>
                    <div class="center-meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo $service_center['s_place']; ?></span>
                    </div>
                    <div class="center-meta-item">
                        <i class="fas fa-envelope"></i>
                        <span><?php echo $service_center['s_email']; ?></span>
                    </div>
                    <div class="center-meta-item">
                        <i class="fas fa-clock"></i>
                        <span>Mon-Sat: 8:00 AM - 6:00 PM</span>
                    </div>
                </div>

            </div>
        </div>

        <div class="container">
            <!-- Main Image -->
            <img src="service-center/controller/<?php echo $service_center['s_photo'] ?>" class="center-image"
                alt="City Central Service">


            <!-- Features Section -->
            <div class="center-section">
                <h2 class="section-heading">Our Services & Features</h2>
                <ul class="features-list">
                    <?php $services = $admin->ret("SELECT * FROM `service` WHERE `s_id` = '$s_id' ");
                                    while($service = $services->fetch(PDO::FETCH_ASSOC)){
                                     ?>
                    <li><i class="fas fa-check-circle"></i><?php echo $service['se_name'] ?></li>
                    <?php  } ?>

                </ul>
            </div>

            <!-- Working Hours Section -->
            <div class="center-section">
                <h2 class="section-heading">Working Hours</h2>
                <div class="working-hours">
                    <div class="working-day">Monday:</div>
                    <div class="working-time">8:00 AM - 6:00 PM</div>
                    <div class="working-day">Tuesday:</div>
                    <div class="working-time">8:00 AM - 6:00 PM</div>
                    <div class="working-day">Wednesday:</div>
                    <div class="working-time">8:00 AM - 6:00 PM</div>
                    <div class="working-day">Thursday:</div>
                    <div class="working-time">8:00 AM - 6:00 PM</div>
                    <div class="working-day">Friday:</div>
                    <div class="working-time">8:00 AM - 6:00 PM</div>
                    <div class="working-day">Saturday:</div>
                    <div class="working-time">9:00 AM - 4:00 PM</div>
                    <div class="working-day">Sunday:</div>
                    <div class="working-time">Closed</div>
                </div>
            </div>



            <!-- Booking Section -->
            <div class="booking-section">
                <h2 class="section-heading">Book a Service</h2>
                <form id="booking-form" method="post" action="controller/add.php">
                    <input type="hidden" value="<?php echo $s_id; ?>" name="s_id">
                    <div class="form-group">
                        <label class="form-label" for="booking-date">Preferred Date</label>
                        <input type="text" id="booking-date" name="date" required class="form-control"
                            placeholder="Select a date">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="booking-time">Preferred Time After</label>
                        <input type="time" id="booking-time" name="time" class="form-control" style="height: 48.85px;"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="booking-location">Service Location</label>
                        <input type="text" id="booking-location" name="location" required class="form-control"
                            placeholder="Enter service location">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="booking-service">Service</label>
                        <select id="booking-service" class="form-control" name="service" required>
                            <option value="" disabled selected>Select a service</option>
                            <?php 
                                $services = $admin->ret("SELECT * FROM `service` WHERE `s_id` = '$s_id'");
                                while($service = $services->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$service['se_name']}'>{$service['se_name']}</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="booking-message">Tell us about your service needs</label>
                        <textarea id="booking-message" class="form-control" name="message" required
                            placeholder="Please describe what service you need and any relevant details about your issue..."></textarea>
                    </div>
                    <button type="submit" name="book-service" class="btn-book">Book Service <i
                            class="fas fa-calendar-check"></i></button>
                </form>
            </div>


        </div>
    </div>

    <?php include 'footer.php'; ?>



    <!-- Include Flatpickr JS -->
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
</body>

</html>