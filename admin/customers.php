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
                        <h5 class="card-title fw-semibold mb-4">Customer Details</h5>
                        <?php
                        $query = $admin->ret("SELECT COUNT(*) as user_count FROM user");
                        $result = $query->fetch(PDO::FETCH_ASSOC);
                        $user_count = $result['user_count'];
                        ?>
                        <div class="alert alert-info" role="alert">
                            Total Customers: <strong><?php echo $user_count; ?></strong>
                        </div>
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">S.No</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = $admin->ret("SELECT u_name, u_email FROM user");
                                $sno = 1;
                                while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>";
                                    echo "<td>{$sno}</td>";
                                    echo "<td>{$row['u_name']}</td>";
                                    echo "<td>{$row['u_email']}</td>";
                                    echo "</tr>";
                                    $sno++;
                                }
                                ?>
                            </tbody>
                        </table>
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
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>
    <?php include 'script.php'; ?>
</body>

</html>