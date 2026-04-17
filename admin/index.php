<?php include 'configuration.php';
$service_centers = $admin->ret("SELECT * FROM service_center");
$service_center_count = $service_centers->rowCount();
$services = $admin->ret("SELECT * FROM service");
$services_count = $services->rowCount();
$users = $admin->ret("SELECT * FROM user");
$users_count = $users->rowCount(); ?>
<!doctype html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
                <!--  Row 1 -->

                <div class="row">


                    <div class="col-lg-4 col-sm-4">
                        <!-- Monthly Earnings -->
                        <div class="card">
                            <div class="card-body">
                                <div class="row alig n-items-start">
                                    <div class="col-8">
                                        <h5 class="card-title mb-10 fw-semibold"> Service Centers</h5>
                                        <h4 class="fw-semibold mb-3"><?php echo $service_center_count; ?></h4>
                                        <div class="d-flex align-items-center pb-1">

                                            <p class="text-dark me-1 fs-3 mb-0"></p>
                                            <p class="fs-3 mb-0"></p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-danger rounded-circle p-7 d-flex align-items-center justify-content-center">
                                                <!-- <i class="ti ti-currency-dollar fs-6"></i> -->
                                                <i class="fas fa-tools"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div id="earning"></div> -->
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-4">
                        <!-- Monthly Earnings -->
                        <div class="card">
                            <div class="card-body">
                                <div class="row alig n-items-start">
                                    <div class="col-8">
                                        <h5 class="card-title mb-10 fw-semibold"> Customers</h5>
                                        <h4 class="fw-semibold mb-3"><?php echo $users_count; ?></h4>
                                        <div class="d-flex align-items-center pb-1">

                                            <p class="text-dark me-1 fs-3 mb-0"></p>
                                            <p class="fs-3 mb-0"></p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-danger rounded-circle p-7 d-flex align-items-center justify-content-center">
                                                <!-- <i class="ti ti-currency-dollar fs-6"></i> -->
                                                <i class="fas fa-user"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div id="earning"></div> -->
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-4">
                        <!-- Monthly Earnings -->
                        <div class="card">
                            <div class="card-body">
                                <div class="row alig n-items-start">
                                    <div class="col-8">
                                        <h5 class="card-title mb-10 fw-semibold">Services</h5>
                                        <h4 class="fw-semibold mb-3"><?php echo $services_count; ?></h4>
                                        <div class="d-flex align-items-center pb-1">

                                            <p class="text-dark me-1 fs-3 mb-0"></p>
                                            <p class="fs-3 mb-0"></p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-end">
                                            <div
                                                class="text-white bg-danger rounded-circle p-7 d-flex align-items-center justify-content-center">
                                                <!-- <i class="ti ti-currency-dollar fs-6"></i> -->
                                                <i class="fas fa-cogs"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div id="earning"></div> -->
                        </div>
                    </div>

                </div>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>

                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>
    <?php include 'script.php'; ?>
</body>

</html>