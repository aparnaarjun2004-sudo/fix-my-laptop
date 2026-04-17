<?php include 'configuration.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <style>
    .star-rating {
        font-size: 20px;
        white-space: nowrap;
    }

    .star.filled {
        color: gold;
    }

    .star.empty {
        color: #ccc;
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
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Feedback</h5>
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Service</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Message</th>
                                    <th scope="col">Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $feedbacks = $admin->ret("SELECT 
    booking.s_id,
    user.u_name, 
    booking.service, 
    feedback.f_date, 
    feedback.message, 
    feedback.rating
FROM feedback
JOIN booking ON feedback.b_id = booking.b_id
JOIN user ON feedback.u_id = user.u_id
 WHERE booking.s_id = '$s_id'");
 while($feedback = $feedbacks->fetch(PDO::FETCH_ASSOC)){ ?>
                                <tr>
                                    <td><?php echo $feedback['u_name']; ?></td>
                                    <td><?php echo $feedback['service']; ?></td>
                                    <td><?php echo $feedback['f_date']; ?></td>
                                    <td><?php echo $feedback['message']; ?></td>
                                    <?php
// Assuming $feedback['rating'] contains a number from 1 to 5
$rating = $feedback['rating']; // Current rating
$maxRating = 5; // Maximum possible rating

echo '<td class="star-rating">';
// Display yellow/filled stars for the rating
for ($i = 1; $i <= $rating; $i++) {
    echo '<span class="star filled">★</span>';
}
// Display empty/outline stars for the remaining
for ($i = $rating + 1; $i <= $maxRating; $i++) {
    echo '<span class="star empty">☆</span>';
}
echo '</td>';
?>
                                </tr>
                                <?php } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
                <br><br><br><br><br><br><br><br><br><br>
                <?php include 'footer.php'; ?>
            </div>

        </div>
    </div>
    <?php include 'script.php'; ?>
</body>

</html>