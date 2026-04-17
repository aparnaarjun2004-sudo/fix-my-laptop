<?php include 'config.php';
$admin = new Admin();

?>
<!DOCTYPE html>
<html>

<head>
    <?php include 'head.php'; ?>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <section
        class="mbr-box mbr-section mbr-section--relative mbr-section--fixed-size mbr-section--full-height mbr-section--bg-adapted mbr-parallax-background mbr-after-navbar"
        id="header1-73" style="background-image: url(assets/images/fix-my-laptop.jpg)">
        <div class="mbr-box__magnet mbr-box__magnet--sm-padding mbr-box__magnet--center-left">
            <div class="mbr-overlay" style="opacity: 0.6; background-color: rgb(215, 215, 215)"></div>
            <div class="mbr-box__container mbr-section__container container">
                <div class="mbr-box mbr-box--stretched">
                    <div class="mbr-box__magnet mbr-box__magnet--center-left">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mbr-hero animated fadeInUp">
                                    <h1 class="mbr-hero__text">
                                        Professional Laptop Repair Services
                                    </h1>
                                    <p class="mbr-hero__subtext">
                                        We specialize in fast and reliable laptop repair services.
                                        From screen replacements to motherboard repairs, our
                                        expert technicians ensure your laptop is back in top
                                        condition.
                                    </p>
                                </div>
                                <div class="mbr-buttons btn-inverse mbr-buttons--left">
                                    <a class="mbr-buttons__btn btn btn-lg animated fadeInUp delay btn-danger"
                                        href="service-centers.php">BOOK A REPAIR</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mbr-arrow mbr-arrow--floating text-center">
                <div class="mbr-section__container container">
                    <a class="mbr-arrow__link" href="#features1-75"><i class="glyphicon glyphicon-menu-down"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="content-2 col-4" id="features1-75" style="background-color: rgb(255, 255, 255)">
        <div class="container">
            <div class="row">
                <div>
                    <div class="thumbnail">
                        <div class="image">
                            <i class="fa fa-desktop fa-5x" style="color: #43c0ff"></i>
                        </div>
                        <div class="caption">
                            <div>
                                <h3>Screen Repair</h3>
                                <p>
                                    Cracked or broken screen? We provide quick and efficient
                                    screen replacements for all laptop brands.
                                </p>
                            </div>
                            <p class="group">
                                <a href="#" class="btn btn-default">READ MORE</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="thumbnail">
                        <div class="image">
                            <i class="fa fa-list fa-5x" style="color: #43c0ff"></i>
                        </div>
                        <div class="caption">
                            <div>
                                <h3>Battery Replacement</h3>
                                <p>
                                    Is your laptop battery draining too fast? Get a long-lasting
                                    battery replacement from our experts.
                                </p>
                            </div>
                            <p class="group">
                                <a href="#" class="btn btn-default">READ MORE</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="thumbnail">
                        <div class="image">
                            <i class="fa fa-rocket fa-5x" style="color: #43c0ff"></i>
                        </div>
                        <div class="caption">
                            <div>
                                <h3>Performance Upgrade</h3>
                                <p>
                                    Upgrade your RAM or SSD to boost your laptop’s speed and
                                    performance.
                                </p>
                            </div>
                            <p class="group">
                                <a href="#" class="btn btn-default">READ MORE</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="thumbnail">
                        <div class="image">
                            <i class="fa fa-wrench fa-5x" style="color: #43c0ff"></i>
                        </div>
                        <div class="caption">
                            <div>
                                <h3>General Repairs</h3>
                                <p>
                                    We fix all types of hardware and software issues, ensuring
                                    your laptop runs smoothly.
                                </p>
                            </div>
                            <p class="group">
                                <a href="#" class="btn btn-default">READ MORE</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="mbr-box mbr-section mbr-section--relative mbr-section--fixed-size mbr-section--full-height mbr-section--bg-adapted mbr-parallax-background"
        id="header1-76" style="background-image: url(assets/images/laptop1.jpg)">
        <div class="mbr-box__magnet mbr-box__magnet--sm-padding mbr-box__magnet--center-left">
            <div class="mbr-overlay" style="opacity: 0.3; background-color: rgb(215, 215, 215)"></div>
            <div class="mbr-box__container mbr-section__container container">
                <div class="mbr-box mbr-box--stretched">
                    <div class="mbr-box__magnet mbr-box__magnet--center-left">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mbr-hero animated fadeInUp">
                                    <h1 class="mbr-hero__text">
                                        Expert Laptop Repair Services
                                    </h1>
                                    <p class="mbr-hero__subtext">
                                        We specialize in diagnosing and fixing all types of laptop
                                        issues, including hardware failures, software problems,
                                        and performance optimization.
                                    </p>
                                </div>
                                <div class="mbr-buttons btn-inverse mbr-buttons--left">
                                    <a class="mbr-buttons__btn btn btn-lg animated fadeInUp delay btn-danger"
                                        href="#">BOOK A REPAIR</a>
                                    <a class="mbr-buttons__btn btn btn-lg btn-default animated fadeInUp delay"
                                        href="#">LEARN MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mbr-arrow mbr-arrow--floating text-center">
                <div class="mbr-section__container container">
                    <a class="mbr-arrow__link" href="#features1-77"><i class="glyphicon glyphicon-menu-down"></i></a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>

</html>