<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Vapestore - VapeLocator</title>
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
                                <a href="<?php echo site_url('web/course'); ?>" class="nav-link active">Vapestore</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/aboutus'); ?>" class="nav-link">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/profile'); ?>" class="nav-link">Profile</a>   
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Vapestore Section Start -->
        <div class="container py-5">
    <div class="section-title text-center mb-4">
        <h2 class="text-primary">Discover Vapestores in Tangerang</h2>
        <p>Find the best places to get your favorite vaping products.</p>
    </div>
    <div class="row">
        <!-- Vapestore 1 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="rounded overflow-hidden shadow-sm mb-2">
                <img class="img-fluid" src="<?=base_url()?>assets/Gambar_Vapestore/Vape1.jpg" alt="Sarang Vapers Larangan">
                <div class="bg-light p-4">
                    <h5>Sarang Vapers Larangan</h5>
                    <p><i class="fa fa-map-marker-alt text-primary"></i> Jl. Larangan Utara No. 12, Tangerang</p>
                    <p><i class="fa fa-clock text-primary"></i> Open: 10:00 AM - 8:00 PM</p>
                    <a href="#" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>

        <!-- Vapestore 2 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="rounded overflow-hidden shadow-sm mb-2">
                <img class="img-fluid" src="<?=base_url()?>assets/Gambar_Vapestore/Vape7.jpg" alt="Violet Vape Store Ciledug">
                <div class="bg-light p-4">
                    <h5>Violet Vape Store Ciledug</h5>
                    <p><i class="fa fa-map-marker-alt text-primary"></i> Jl. Ciledug Raya No. 45, Tangerang</p>
                    <p><i class="fa fa-clock text-primary"></i> Open: 11:00 AM - 9:00 PM</p>
                    <a href="#" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>

        <!-- Vapestore 3 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="rounded overflow-hidden shadow-sm mb-2">
                <img class="img-fluid" src="<?=base_url()?>assets/Gambar_Vapestore/Vape15.jpg" alt="Vaporitzy Chapter 3">
                <div class="bg-light p-4">
                    <h5>Vaporitzy Chapter 3</h5>
                    <p><i class="fa fa-map-marker-alt text-primary"></i> Jl. Sudirman No. 25, Tangerang</p>
                    <p><i class="fa fa-clock text-primary"></i> Open: 10:00 AM - 10:00 PM</p>
                    <a href="#" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>

        <!-- Vapestore 4 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="rounded overflow-hidden shadow-sm mb-2">
                <img class="img-fluid" src="<?=base_url()?>assets/Gambar_Vapestore/Vape13.jpg" alt="69ERS Vape Karang Tengah">
                <div class="bg-light p-4">
                    <h5>69ERS Vape Karang Tengah</h5>
                    <p><i class="fa fa-map-marker-alt text-primary"></i> Jl. Karang Tengah No. 8, Tangerang</p>
                    <p><i class="fa fa-clock text-primary"></i> Open: 09:00 AM - 8:00 PM</p>
                    <a href="#" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>

        <!-- Vapestore 5 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="rounded overflow-hidden shadow-sm mb-2">
                <img class="img-fluid" src="<?=base_url()?>assets/Gambar_Vapestore/Vape5.jpg" alt="NU Vapestore">
                <div class="bg-light p-4">
                    <h5>NU Vapestore</h5>
                    <p><i class="fa fa-map-marker-alt text-primary"></i> Jl. Bintaro Utama No. 11, Tangerang</p>
                    <p><i class="fa fa-clock text-primary"></i> Open: 10:00 AM - 9:00 PM</p>
                    <a href="#" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>

        <!-- Vapestore 6 -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="rounded overflow-hidden shadow-sm mb-2">
                <img class="img-fluid" src="<?=base_url()?>assets/Gambar_Vapestore/Vape4.jpg" alt="CILSCLOUD">
                <div class="bg-light p-4">
                    <h5>CILSCLOUD</h5>
                    <p><i class="fa fa-map-marker-alt text-primary"></i> Jl. Tangerang Indah No. 17, Tangerang</p>
                    <p><i class="fa fa-clock text-primary"></i> Open: 10:00 AM - 10:00 PM</p>
                    <a href="#" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
        </div>
            <div class="text-align-center">
            <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2"> View More <i class="fa fa-arrow-down ml-2"></i> </a>
        </div>
    </div>
</div>

    <!-- Vapestore Section End -->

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

            <!-- Additional Items can be added here -->
        </div>
    </div>
    <!-- Vapestore Section End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>