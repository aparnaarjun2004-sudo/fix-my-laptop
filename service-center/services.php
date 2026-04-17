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
                        <h5 class="card-title fw-semibold mb-4">Services</h5>
                        <form method="post" action="controller/add.php">
                            <input type="hidden" name="s_id" value="<?php echo $s_id; ?>" />
                            <div class="mb-3 col-4">
                                <label for="exampleInputEmail1" class="form-label">Add Services</label>
                                <input type="text" class="form-control" id="exampleInputEmail1" name="service"
                                    aria-describedby="emailHelp" />
                            </div>


                            <button type="submit" name="add-service" class="btn btn-primary">
                                Add
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Services</h5>
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $service_table = $admin->ret("SELECT * FROM `service` WHERE `s_id` = '$s_id'"); 
                                while ($service_row = $service_table->fetch(PDO::FETCH_ASSOC)) { ?>
                                <tr>
                                    <td><?php echo $service_row['se_name']; ?></td>
                                    <td>
                                        <a href="controller/delete.php?se_id=<?php echo $service_row['se_id']; ?>"
                                            class="btn btn-sm btn-danger">Delete</a>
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
        <?php include 'script.php'; ?>
</body>

</html>