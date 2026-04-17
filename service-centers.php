<?php include 'configuration.php';
?>
<!DOCTYPE html>
<html>

<head>
    <?php include 'head.php'; ?>
    <style>
    .service-centers {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .section-title h2 {
        font-size: 36px;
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

    .card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        margin-bottom: 30px;
        height: 100%;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .card-img-top {
        height: 266px;
        object-fit: cover;
    }

    .card-body {
        padding: 25px;
    }

    .card-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #333;
    }

    .center-info {
        margin-bottom: 20px;
    }

    .center-info p {
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }

    .center-info i {
        min-width: 25px;
        color: #007bff;
        margin-right: 10px;
    }

    .center-features ul {
        padding-left: 0;
        list-style-type: none;
    }

    .center-features li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
    }

    .center-features i {
        color: #28a745;
        margin-right: 10px;
    }

    .btn-view {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        margin-top: 15px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-view:hover {
        background-color: #0069d9;
        transform: scale(1.05);
        text-decoration: none;
        color: white;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <!-- Service Centers Section -->
    <section class="service-centers">
        <div class="container">
            <div class="section-title">
                <h2>Service Centers</h2>
                <p>Find the nearest service center to get professional assistance</p>
            </div>

            <div class="row">
                <?php $service_center_table = $admin->ret("SELECT * FROM service_center WHERE s_status = 'accepted'");
                while ($service_center = $service_center_table->fetch(PDO::FETCH_ASSOC)) {
                    $s_id = $service_center['s_id'];
                    ?>
                <!-- Service Center Card 1 -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card">
                        <img src="service-center/controller/<?php echo $service_center['s_photo']; ?>"
                            class="card-img-top" alt="City Central Service"
                            style="width: 100%; height: 266px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $service_center['s_name']; ?></h5>
                            <div class="center-info">
                                <p><i class="fas fa-phone-alt"></i>+91 <?php echo $service_center['s_phonenumber']; ?>
                                </p>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo $service_center['s_place']; ?></p>
                            </div>
                            <div class="center-features">
                                <ul>
                                    <?php $services = $admin->ret("SELECT * FROM `service` WHERE `s_id` = '$s_id' LIMIT 3 ");
                                    while($service = $services->fetch(PDO::FETCH_ASSOC)){
                                     ?>
                                    <li><i class="fas fa-check-circle"></i> <?php echo $service['se_name'] ?></li>
                                    <?php  } ?>
                            </div>
                            <a href="service-center.php?s_id=<?php echo $s_id; ?>" class="btn btn-view">View
                                Details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php } ?>


            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>

</html>