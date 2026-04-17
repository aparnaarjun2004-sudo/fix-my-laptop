<?php include 'configuration.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>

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
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Service Centers</h5>
                        <?php
                        $query = $admin->ret("SELECT 
                            COUNT(CASE WHEN s_status = 'new' THEN 1 END) as new_count,
                            COUNT(CASE WHEN s_status = 'accepted' THEN 1 END) as accepted_count,
                            COUNT(CASE WHEN s_status = 'rejected' THEN 1 END) as rejected_count 
                            FROM service_center");
                        $result = $query->fetch(PDO::FETCH_ASSOC);
                        $new_count = $result['new_count'];
                        $accepted_count = $result['accepted_count'];
                        $rejected_count = $result['rejected_count'];
                        ?>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-warning bg-opacity-10 border-warning">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-clock text-warning fs-5 me-2"></i>
                                            <div>
                                                <h6 class="mb-1">New Requests</h6>
                                                <h4 class="mb-0 text-warning"><?php echo $new_count; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-success bg-opacity-10 border-success">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-check text-success fs-5 me-2"></i>
                                            <div>
                                                <h6 class="mb-1">Accepted Centers</h6>
                                                <h4 class="mb-0 text-success"><?php echo $accepted_count; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-danger bg-opacity-10 border-danger">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-x text-danger fs-5 me-2"></i>
                                            <div>
                                                <h6 class="mb-1">Rejected Centers</h6>
                                                <h4 class="mb-0 text-danger"><?php echo $rejected_count; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Photo</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Place</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM service_center";
                                $result = $admin->ret($query);
                                while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                ?>
                                <tr>
                                    <td><img style="height: 160px; width: 140px;"
                                            src="../service-center/controller/<?php echo $row['s_photo']; ?>"
                                            alt="Service Center" class="table-img"></td>
                                    <td><?php echo $row['s_name']; ?></td>
                                    <td><?php echo $row['s_email']; ?></td>
                                    <td><?php echo $row['s_phonenumber']; ?></td>
                                    <td><?php echo $row['s_place']; ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = '';
                                        switch($row['s_status']) {
                                            case 'accepted':
                                                $statusClass = 'text-success';
                                                break;
                                            case 'rejected':
                                                $statusClass = 'text-danger';
                                                break;
                                            default:
                                                $statusClass = 'text-warning';
                                        }
                                        ?>
                                        <span class="<?php echo $statusClass; ?> fw-semibold">
                                            <?php echo ucfirst($row['s_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($row['s_status'] == 'new' || $row['s_status'] == 'rejected') { ?>
                                        <a href="controller/update.php?action=accept&s_id=<?php echo $row['s_id']; ?>"
                                            class="btn btn-sm btn-success action-btn">Accept</a>
                                        <?php } ?>
                                        <?php if($row['s_status'] == 'accepted') { ?>
                                        <a href="controller/update.php?action=reject&s_id=<?php echo $row['s_id']; ?>"
                                            class="btn btn-sm btn-danger action-btn">Reject</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>
    <?php include 'script.php'; ?>
</body>

</html>