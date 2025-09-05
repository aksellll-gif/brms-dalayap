<?php
include 'config/condb.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="icon" href="assets/images/logo.png">
    <link rel="stylesheet" href="assets/webfonts/fa-brands-400.ttf">
    <link rel="stylesheet" href="assets/webfonts/fa-solid-900.ttf">
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>Brgy.Dalayap, Pampanga</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-3">
            <a class="navbar-brand fw-bold fs-5 text-light" href="#">
                Brgy.Dalayap, Pampanga
            </a>
            <?php
            if (isset($_SESSION['user_id'])) {
                $user_id = $_SESSION['user_id'];

                $userQuery = "SELECT * FROM user_account WHERE  user_id = '$user_id' ";
                $userResult = mysqli_query($conn, $userQuery);

                if ($userResult) {
            ?>
                    <a href="config/logout.php" class="btn btn-outline-light ms-1">Log Out</a>
                <?php
                }
            } else {
                ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-light text-center">
                        <li class="nav-item">
                            <a class="nav-link text-light" id="loglink" aria-current="page" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Log In</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" id="loglink" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">Register</a>
                        </li>
                    </ul>
                </div>
            <?php
            }
            ?>
        </div>
    </nav>

    <!-- header/landing page -->
    <section id="hero_section">
        <div class="container container-fluid">
            <div class="row">
                <div class="col-md-3"></div> <!-- Spacer for small and extra small devices -->
                <div class="col-md-6 col-sm-12 text-center text-light mt-lg-3 pt-lg-3 pt-sm-5">
                    <!-- Show image on small screens and larger -->
                    <p style="
  position: relative;
  background: rgba(165, 165, 165, 0.1);
  backdrop-filter: blur(3px);
  -webkit-backdrop-filter: blur(3px);
  color: #fff;
  padding: 2rem;
  border-radius: 12px;
  max-width: 700px;
  margin: 3rem auto;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  box-shadow: 0 8px 24px rgba(0,0,0,0.3);
  background-image: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.2));
  line-height: 1.6;
">
                        The thriving agricultural community of Barangay Dalayap is located in Candaba, Pampanga, Philippines. The 2022 census revealed that there are 605 households in total, with 753 families and a population of 2,390 individuals. The village is famous for growing rice, vegetables, and fruits, as well as raising animals and being involved in small-scale businesses like bamboo production. The barangay council, under the leadership of Barangay Chairman Wilfredo C. Bulaon, effectively manages public amenities like a barangay hall, health center, daycare center, and Dalayap Elementary School, improving the health and progress of the community.
                    </p>
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        $user_id = $_SESSION['user_id'];

                        $userQuery = "SELECT * FROM user_account WHERE  user_id = '$user_id' ";
                        $userResult = mysqli_query($conn, $userQuery);

                        if ($userResult->num_rows > 0) {
                            $user = $userResult->fetch_assoc();
                            $user_fullname = $user['user_firstname'] . " " . $user['user_lastname'];
                            $user_email = $user['user_email'];
                    ?>
                            <button class="btn btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#notificationModal<?= $user['user_id'] ?>">Request Document</button>
                            <!-- notification modal -->
                            <div class="modal fade" id="notificationModal<?= $user['user_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-body text-dark text-center p-3">
                                            <h3>Request a Document.</h3>
                                            <div class="border-bottom mb-2"></div>
                                            <form action="function/document.php" method="post" class="px-4">
                                                <input type="text" name="user_fullname" value="<?= $user_fullname ?>" hidden>
                                                <input type="text" name="user_email" value=" <?= $user_email ?> " hidden>
                                                <label for="document_type" class="form-label fw-bold">DOCUMENT</label>
                                                <select name="document_type" id="" class="form-select px-3">
                                                    <option value="" selected></option>
                                                    <option value="Clearance">Barangay Clearance</option>
                                                    <option value="Indigency">Barangay Indigency</option>
                                                </select>
                                                <label for="user_purpose" class="form-label fw-bold mt-2">PURPOSE</label>
                                                <input type="text" class="form-control" name="user_purpose" autocomplete="off" required>
                                                <button class="btn btn-primary float-end mt-3" name="requestBtn">Request</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                    } else {
                        ?>
                        <button class="btn btn-outline-dark fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">Get Started</button>
                    <?php
                    }
                    ?>


                    <!-- modal for creatiing account -->
                    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body text-dark text-center p-3">
                                    <h3>Create an account.</h3>
                                    <div class="border-bottom text-dark"></div>
                                    <form action="config/register.php" method="post" class="px-4 text-start mt-3">
                                        <label for="user_firstname" class="form-label fw-bold">FIRSTNAME</label>
                                        <input type="text" class="form-control mb-2" name="user_firstname" autocomplete="off" required>
                                        <label for="user_lastname" class="form-label fw-bold">LASTNAME</label>
                                        <input type="text" class="form-control mb-2" name="user_lastname" autocomplete="off" required>
                                        <label for="user_email" class="form-label fw-bold">EMAIL</label>
                                        <input type="email" class="form-control mb-2" name="user_email" autocomplete="off" required>
                                        <label for="user_password" class="form-label fw-bold">PASSWORD</label>
                                        <input type="password" class="form-control mb-2" name="user_password" autocomplete="off" required>

                                        <a href="" type="button" data-bs-toggle="modal" data-bs-target="#loginModal" class="nav-link text-primary text-end mb-2">Already have an account.</a>
                                        <button class="btn btn-outline-danger fw-bold float-end" name="registerBtn">Register</button>
                                        <button type="button" class="btn btn-secondary fw-bold float-end me-1" data-bs-dismiss="modal">Close</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- log in modal -->
                    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body text-dark text-center p-3">
                                    <h3>Log In</h3>
                                    <div class="border-bottom text-dark"></div>
                                    <form action="config/login.php" method="post" class="px-4 text-start mt-3">
                                        <label for="user_email" class="form-label fw-bold">EMAIL</label>
                                        <input type="email" class="form-control mb-2" name="user_email" autocomplete="off" required>
                                        <label for="user_password" class="form-label fw-bold">PASSWORD</label>
                                        <input type="password" class="form-control mb-2" name="user_password" autocomplete="off" required>

                                        <a role="button" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" class="nav-link text-end pe-0 my-2 text-primary">Forgot your password?</a>
                                        <button class="btn btn-outline-danger fw-bold float-end" name="loginBtn">Log In</button>
                                        <button type="button" class="btn btn-secondary fw-bold float-end me-1" data-bs-dismiss="modal">Close</button>
                                    </form>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body text-center">
                                    <h5 class="text-dark">Enter your Email and Username to change to password.</h5>
                                    <div class="border-bottom mb-2"></div>
                                    <form action="code/reset_password.php" method="post" class="px-3 text-start">
                                        <label for="user_email" class="form-label fw-bold text-dark">EMAIL</label>
                                        <input type="email" class="form-control mb-2" name="user_email" autocomplete="off" required>
                                        <label for="user_firstname" class="form-label fw-bold text-dark">USERNAME</label>
                                        <input type="text" class="form-control mb-3" name="user_firstname" autocomplete="off" required>
                                        <button class="btn btn-outline-success float-end" name="passwordBtn">Send Email</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-3"></div> <!-- spacer for small and extra small devices -->
            </div>
        </div>
    </section>

    <!-- mission/vision and officials -->
    <section id="official_section">
        <div class="container container-fluid">
            <h1 class="text-center">BARANGAY OFFICIALS</h1>
            <div class="border-bottom"></div>

            <div class="row py-3 text-center g-3">
                <div class="col-md-6 col-sm-12 p-3" id="column1" data-aos="fade-up" data-aos-anchor-placement="top-center" style="border: 1px solid var(--orange); border-radius: 10px;">
                    <h4>Barangay Officials</h4>
                    <div class="border-bottom"></div>
                    <?php
                    $brgyQuery = "SELECT * FROM brgy_officials";
                    $brgyResult = mysqli_query($conn, $brgyQuery);

                    if ($brgyResult->num_rows > 0) {
                        while ($official = $brgyResult->fetch_assoc()) {
                    ?>
                            <p class="fw-bold mt-1">KAPITAN <br> <?= $official['captain_name'] ?></p>
                            <div class="row">
                                <div class="border-bottom"></div>
                                <p class="fw-bold mt-1 mb-0">KAGAWAD</p>
                                <div class="col-md-6 col-sm-12 text-center">
                                    <p class="fs-6 mb-0"><?= $official['kagawad1'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad3'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad5'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad7'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad9'] ?></p>
                                </div>
                                <div class="col-md-6 col-sm-12 text-center">
                                    <p class="fs-6 mb-0"><?= $official['kagawad2'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad4'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad6'] ?></p>
                                    <p class="fs-6 mb-0"><?= $official['kagawad8'] ?></p>
                                </div>
                            </div>
                </div>
                <!-- <div class="col-md-6 col-sm-12" id="column2" data-aos="zoom-in" style="border: 1px solid var(--red2); border-radius: 10px;">
                    <div class="row py-4">
                        <div class="col" data-aos="fade-up" data-aos-anchor-placement="top-bottom">
                            <h3>Mission</h3>
                            <p class="lead">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                    <div class="border-bottom"></div>
                    <div class="row py-2">
                        <div class="col" data-aos="fade-up" data-aos-anchor-placement="top-bottom">
                            <h3>Vision</h3>
                            <p class="lead">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aspernatur?</p>
                        </div>
                    </div>
                </div> -->
                <div class="col-md-6 col-sm-12 p-3" id="column3" data-aos="fade-up" data-aos-anchor-placement="top-center" style="border: 1px solid var(--orange); border-radius: 10px;">
                    <h4>Sangguniang Kabataan</h4>
                    <div class="border-bottom"></div>
                    <p class="fw-bold mt-1">SK CHAIRMAN <br> <?= $official['sk_captain'] ?></p>
                    <div class="row">
                        <div class="border-bottom"></div>
                        <p class="fw-bold mt-1 mb-0 text-center">KAGAWAD</p>
                        <div class="col-md-6 col-sm-12">
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad1'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad3'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad5'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad7'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad9'] ?></p>
                        </div>
                        <div class="col-md-6 col-sm-12 text-center">
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad2'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad4'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad6'] ?></p>
                            <p class="fs-6 mb-0"><?= $official['sk_kagawad8'] ?></p>
                        </div>
                    </div>
            <?php
                        }
                    }
            ?>
                </div>
            </div>

            <div class="border-bottom mb-3 fw-bold text-danger"></div>
        </div>
    </section>

    <!-- activity -->
    <section id="activity_section">
        <div class="container container-fluid p-3">
            <h1 class="text-center text-light">CONTACT US</h1>
            <div class="row">
                <div class="col-lg-6 col-sm-12 p-md-5">
                    <h3 class="text-warning mb-3 text-center">Blotter Report <div class="border-bottom text-light"></div>
                    </h3>
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        $user_id = $_SESSION['user_id'];
                        $userQuery = "SELECT * FROM user_account WHERE user_id = '$user_id' ";
                        $userQueryResult = mysqli_query($conn, $userQuery);

                        if ($userQueryResult->num_rows > 0) {
                            $user = $userQueryResult->fetch_assoc();
                            if ($user['user_id'] != "") {
                    ?>
                                <form action="function/blotter.php" method="post" enctype="multipart/form-data" class="px-5">
                                    <input type="hidden" class="form-control mb-3" name="user_id" value="<?= $user['user_id'] ?>" hidden>
                                    <label for="user_fullname" class="form-label fw-bold text-light">FULLNAME</label>
                                    <input type="text" class="form-control mb-3" name="user_fullname" placeholder="e.g. Juan Dela Cruz" autocomplete="off" required>
                                    <label for="user_email" class="form-label fw-bold text-light">EMAIL</label>
                                    <input type="email" class="form-control mb-3" name="user_email" autocomplete="off" placeholder="e.g. juan@gmail.com" required>
                                    <label for="user_blotter" class="form-label fw-bold text-light">DESCRIPTION</label>
                                    <textarea name="user_blotter" id="user_blotter" cols="30" rows="10" class="form-control" placeholder="Type your concern here..."></textarea>

                                    <button class="btn btn-primary float-end mt-2" name="submitBlotter">SUBMIT</button>
                                </form>
                    <?php
                            } else {
                                echo "User ID not found.";
                            }
                        }
                    } else {
                        echo "<h2 class='text-danger text-center'>You Must Log In to send a Blotter Report.</h2>";
                    }
                    ?>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <h2 class="text-center text-warning">ACTIVITIES</h2>
                    <div class="border-bottom text-light"></div>

                    <!-- carousel -->
                    <div class="row mt-5">
                        <div class="col">

                            <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active" data-bs-interval="10000">
                                        <img src="assets/images/image1.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block text-light">
                                            <h5>August 15, 2023</h5>
                                            <p>Gratitude from Dalayap ES: Fulfillment of Promise for Graduating Students' Uniforms and Supplies (2022-2023 Academic Year)"</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item" data-bs-interval="2000">
                                        <img src="assets/images/image2.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block fw-bold text-light">
                                            <h5>July 31, 2020</h5>
                                            <p>Social Amelioration Program (SAP) Distribution</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/images/image3.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block fw-bold text-light">
                                            <h5>January 29, 2021</h5>
                                            <p>Onsite Inspection and Road Clearing Operation by Municipal Road Clearing Task Force at Barangay Dalayap</p>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                        <div class="border-bottom text-warning mt-5"></div>
                        <div class="row text-center text-light mt-2">
                            <div class="col">
                                <p class="lead text-light"><span class="fw-bold">MISSION</span> <br>
                                    Draw the Barangay, Closer to the people and promote them to bestow maximum trust in accounting the desired outcome in the implementation of program and projects of the Barangay that will lead to a well Develop Socio Economic and secure community, Drug - Free barangay, Calm and Disciplined Leaders and as well as Constituents and God Fearing Community.
                                </p>
                            </div>
                            <div class="col">
                                <p class="lead text-light">
                                    <span class="fw-bold">VISION</span> <br>
                                    A healthy and progressive community where
                                    Empowered families have way into development services,
                                    Opportunities and control the sources to meet present and future needs, determine the direction of their live assure their duties and responsibility in tandem with other under a firm/descend and progressive Barangay officials.

                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- footer -->
    <section id="footer_section">
        <div class="container container-fluid p-3 justify-content-center align-items-center text-center">
            <div class="row text-center justify-content-center align-items-center">
                <div class="col">

                </div>
                <div class="col-8 col-sm-12 text-center justify-content-center align-items-center">
                    <h2 class="text-light dalayap">Brgy.Dalayap, Pampanga</h2>
                    <ul class="nav text-center  justify-content-center align-items-center">
                        <li class="nav-item text-center">
                            <a href="https://www.facebook.com/barangaydalayapcandaba.pampanga" class="nav-link text-warning text-center fs-2">
                                <i class="fa-brands fa-square-facebook text-center"></i>
                            </a>
                        </li>
                        <li class="nav-item text-center">
                            <a href="" class="nav-link text-warning text-center fs-2">
                                <i class="fa-solid fa-envelope text-center"></i>
                            </a>
                        </li>
                    </ul>
                    <p class="fw-bold text-light mb-0">Phone no.: +63 905-968-0814</p>
                    <p class="lead mb-0 mt-2 fs-6">Copyright 2024</p>
                </div>
                <div class="col">

                </div>
            </div>
        </div>
    </section>

    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/sweetalert.js"></script>
    <?php
    if (isset($_SESSION['message']) && $_SESSION['icon'] != '') {
    ?>
        <script>
            swal({
                title: '<?php echo $_SESSION['message'] ?>',
                icon: '<?php echo $_SESSION['icon'] ?>',
                button: "OKAY",
            });
        </script>
    <?php
        unset($_SESSION['message']);
    }
    ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>