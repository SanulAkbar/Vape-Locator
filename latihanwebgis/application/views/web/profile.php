<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Profile - VapeLocator</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="<?=base_url()?>assets/web/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?=base_url()?>assets/web/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?=base_url()?>assets/web/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid d-none d-lg-block">
        <div class="row align-items-center py-4 px-xl-5">   
        <i class="fa fa-2x fa-store text-primary mr-3"></i>
            <div class="col-lg-3">
                <a href="" class="text-decoration-none">
                    <h1 class="m-0"><span class="text-primary">Vape</span>Locator</h1>
                </a>
            </div>
                <div class="d-inline-flex align-items-center">
                    <div class="text-center">
                        <h6 class="font-weight-semi-bold mb-1">"Rasakan pengalaman vaping terbaik hanya di vape store Tangerang, di mana kualitas bertemu inovasi"</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid">
    <div class="row border-top px-xl-5 justify-content-center">
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
            <a class="d-flex align-items-center justify-content-center bg-secondary text-decoration-none">
            <div class="col-lg-10">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                    <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="." class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/map'); ?>" class="nav-link">Map</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/course'); ?>" class="nav-link">Vapestore</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/aboutus'); ?>" class="nav-link">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/profile'); ?>" class="nav-link active">Profile</a>   
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Profile Page Content Start -->
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                    <img class="img-fluid rounded mb-4 mb-lg-0" src="<?=base_url()?>assets/sanul.jpeg" alt="">
                        <h5 class="card-title">Muhammad Sanul Akbar</h5>
                        <p class="text-muted">Vape Enthusiast</p>
                        <button class="btn btn-orange btn-sm">Edit Profile</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-orange text-white">
                        <h5>Profile Details</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" class="form-control" id="name" value="Muhammad Sanul Akbar">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" class="form-control" id="email" value="sanul.akbar27@gmail.com">
                            </div>
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" class="form-control" id="location" value="Tangerang">
                            </div>
                            <button type="submit" class="btn btn-orange">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Profile Page Content End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
        <div class="row pt-5">
            <div class="col-lg-7 col-md-12">
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Contact</h5>
                        <p><i class="fa fa-map-marker-alt mr-2"></i>Jl. Ciledug Raya No.6, Tangerang, 15156, Indonesia</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>0817 5421 2147</p>
                        <p><i class="fa fa-envelope mr-2"></i>vapeloc@dah.com</p>
                        <div class="d-flex justify-content-start mt-4">
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-outline-light btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Our Mitra</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Oxva</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Foom</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Lost Vape</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Ursa</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-12 mb-5">
                <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Email us</h5>
                <div class="w-100">
                    <div class="input-group">
                        <input type="text" class="form-control border-light" style="padding: 30px;" placeholder="Your Text">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4">Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
                <p class="m-0 text-white">&copy; <a href="#">VapeLocator</a>. All Rights Reserved. Designed by <a href="https://htmlcodex.com">HTML Codex</a>
                </p>
            </div>
            <div class="col-lg-6 text-center text-md-right">
                <ul class="nav d-inline-flex">
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Privacy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Terms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Help</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/<?=base_url()?>assets/web/js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url()?>assets/web/lib/easing/easing.min.js"></script>
    <script src="<?=base_url()?>assets/web/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="<?=base_url()?>assets/web/mail/jqBootstrapValidation.min.js"></script>
    <script src="<?=base_url()?>assets/web/mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="<?=base_url()?>assets/web/js/main.js"></script>
</body>

</html>