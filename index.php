<?php
require_once 'includes/config.php';
$pageTitle = 'Home';
$totalBookings  = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$totalServices  = $conn->query("SELECT COUNT(*) as c FROM services WHERE status='active'")->fetch_assoc()['c'];
$totalUsers     = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$totalMechanics = $conn->query("SELECT COUNT(*) as c FROM mechanics")->fetch_assoc()['c'];
$services       = $conn->query("SELECT * FROM services WHERE status='active' ORDER BY id LIMIT 4");
$reviews        = $conn->query("SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id=u.id ORDER BY r.id DESC LIMIT 4");
?>
<?php include 'includes/header.php'; ?>

<!-- Carousel -->
<div class="container-fluid p-0 mb-5">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="img/carousel-bg-1.jpg" alt="VehServ" style="max-height:600px;object-fit:cover;">
                <div class="carousel-caption d-flex align-items-center">
                    <div class="container">
                        <div class="row align-items-center justify-content-center justify-content-lg-start">
                            <div class="col-10 col-lg-7 text-center text-lg-start">
                                <h6 class="text-white text-uppercase mb-3 animated slideInDown">// Professional Service //</h6>
                                <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">Qualified Car Repair & Service Center</h1>
                                <a href="<?= isLoggedIn() ? SITE_URL.'/user/book_service.php' : SITE_URL.'/register.php' ?>" class="btn btn-primary py-3 px-5 animated slideInDown me-3">Book Now<i class="fa fa-arrow-right ms-3"></i></a>
                                <a href="<?= SITE_URL ?>/index.php#services" class="btn btn-outline-light py-3 px-5 animated slideInDown">Our Services</a>
                            </div>
                            <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                <img class="img-fluid" src="img/carousel-1.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img class="w-100" src="img/carousel-bg-2.jpg" alt="VehServ" style="max-height:600px;object-fit:cover;">
                <div class="carousel-caption d-flex align-items-center">
                    <div class="container">
                        <div class="row align-items-center justify-content-center justify-content-lg-start">
                            <div class="col-10 col-lg-7 text-center text-lg-start">
                                <h6 class="text-white text-uppercase mb-3 animated slideInDown">// Online Booking //</h6>
                                <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">Book Your Vehicle Service Online — Fast & Easy</h1>
                                <a href="<?= isLoggedIn() ? SITE_URL.'/user/book_service.php' : SITE_URL.'/register.php' ?>" class="btn btn-primary py-3 px-5 animated slideInDown">Get Started<i class="fa fa-arrow-right ms-3"></i></a>
                            </div>
                            <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                <img class="img-fluid" src="img/carousel-2.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</div>

<!-- Features -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="d-flex py-5 px-4">
                    <i class="fa fa-certificate fa-3x text-primary flex-shrink-0"></i>
                    <div class="ps-4">
                        <h5 class="mb-3">Quality Servicing</h5>
                        <p>Certified mechanics using only genuine parts and latest diagnostic equipment for every service.</p>
                        <a class="text-secondary border-bottom" href="<?= SITE_URL ?>/index.php#services">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="d-flex bg-light py-5 px-4">
                    <i class="fa fa-users-cog fa-3x text-primary flex-shrink-0"></i>
                    <div class="ps-4">
                        <h5 class="mb-3">Expert Technicians</h5>
                        <p>Our experienced and certified mechanics handle all types of vehicle issues with precision.</p>
                        <a class="text-secondary border-bottom" href="<?= SITE_URL ?>/index.php#about">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="d-flex py-5 px-4">
                    <i class="fa fa-tools fa-3x text-primary flex-shrink-0"></i>
                    <div class="ps-4">
                        <h5 class="mb-3">Easy Online Booking</h5>
                        <p>Book your service in minutes online. Choose your date, time, and preferred mechanic.</p>
                        <a class="text-secondary border-bottom" href="<?= isLoggedIn() ? SITE_URL.'/user/book_service.php' : SITE_URL.'/register.php' ?>">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- About -->
<div class="container-xxl py-5" id="about">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 pt-4" style="min-height:400px;">
                <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                    <img class="position-absolute img-fluid w-100 h-100" src="img/about.jpg" style="object-fit:cover;" alt="">
                    <div class="position-absolute top-0 end-0 mt-n4 me-n4 py-4 px-5" style="background:rgba(0,0,0,.08);">
                        <h1 class="display-4 text-white mb-0">15 <span class="fs-4">Years</span></h1>
                        <h4 class="text-white">Experience</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h6 class="text-primary text-uppercase">// About Us //</h6>
                <h1 class="mb-4"><span class="text-primary">VehServ</span> Is The Best Place For Your Auto Care</h1>
                <p class="mb-4">We are a trusted vehicle service center offering professional car maintenance and repair services. With experienced mechanics and modern equipment, we ensure your vehicle runs at its best — all bookable online at your convenience.</p>
                <div class="row g-4 mb-3 pb-3">
                    <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                        <div class="d-flex">
                            <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width:45px;height:45px;">
                                <span class="fw-bold text-secondary">01</span>
                            </div>
                            <div class="ps-3">
                                <h6>Professional &amp; Expert Mechanics</h6>
                                <span>Certified technicians for all makes and models of vehicles.</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                        <div class="d-flex">
                            <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width:45px;height:45px;">
                                <span class="fw-bold text-secondary">02</span>
                            </div>
                            <div class="ps-3">
                                <h6>Transparent Pricing</h6>
                                <span>Know the cost upfront — no hidden charges or surprises.</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                        <div class="d-flex">
                            <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width:45px;height:45px;">
                                <span class="fw-bold text-secondary">03</span>
                            </div>
                            <div class="ps-3">
                                <h6>Online Booking System</h6>
                                <span>Book, track and manage your service appointments online 24/7.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="<?= SITE_URL ?>/index.php#about" class="btn btn-primary py-3 px-5">Read More<i class="fa fa-arrow-right ms-3"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Facts -->
<div class="container-fluid fact bg-dark my-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                <i class="fa fa-car fa-2x text-white mb-3"></i>
                <h2 class="text-white mb-2" data-toggle="counter-up"><?= $totalBookings ?></h2>
                <p class="text-white mb-0">Bookings Completed</p>
            </div>
            <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                <i class="fa fa-users-cog fa-2x text-white mb-3"></i>
                <h2 class="text-white mb-2" data-toggle="counter-up"><?= $totalMechanics ?></h2>
                <p class="text-white mb-0">Expert Technicians</p>
            </div>
            <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                <i class="fa fa-users fa-2x text-white mb-3"></i>
                <h2 class="text-white mb-2" data-toggle="counter-up"><?= $totalUsers ?></h2>
                <p class="text-white mb-0">Happy Customers</p>
            </div>
            <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                <i class="fa fa-tools fa-2x text-white mb-3"></i>
                <h2 class="text-white mb-2" data-toggle="counter-up"><?= $totalServices ?></h2>
                <p class="text-white mb-0">Services Available</p>
            </div>
        </div>
    </div>
</div>

<!-- How It Works -->
<div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="text-center">
            <h6 class="text-primary text-uppercase">// Process //</h6>
            <h1 class="mb-5">How It Works</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="step-card h-100">
                    <div class="step-number">1</div>
                    <h5 class="mb-3">Choose Service</h5>
                    <p class="mb-0 text-muted">Select from our wide range of services and pick a convenient date & time.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="step-card h-100">
                    <div class="step-number">2</div>
                    <h5 class="mb-3">Drop Your Car</h5>
                    <p class="mb-0 text-muted">Bring your vehicle to our service center and drop off your keys.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="step-card h-100">
                    <div class="step-number">3</div>
                    <h5 class="mb-3">Expert Servicing</h5>
                    <p class="mb-0 text-muted">Our certified mechanics will diagnose and repair your vehicle efficiently.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="step-card h-100">
                    <div class="step-number">4</div>
                    <h5 class="mb-3">Ready to Go</h5>
                    <p class="mb-0 text-muted">Pay securely online or in person and drive away with confidence.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Tab Section -->
<div class="container-xxl service py-5" id="services">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Our Services //</h6>
            <h1 class="mb-5">Explore Our Services</h1>
        </div>
        <div class="row g-4 wow fadeInUp" data-wow-delay="0.3s">
            <div class="col-lg-4">
                <div class="nav w-100 nav-pills me-4">
                    <?php
                    $svcList = $conn->query("SELECT * FROM services WHERE status='active' LIMIT 4");
                    $svcArr = [];
                    while($s = $svcList->fetch_assoc()) $svcArr[] = $s;
                    $svcIcons = ['fa-car-side','fa-car','fa-cog','fa-oil-can'];
                    $svcImgs  = ['service-1.jpg','service-2.jpg','service-3.jpg','service-4.jpg'];
                    foreach($svcArr as $i => $s):
                    ?>
                    <button class="nav-link w-100 d-flex align-items-center text-start p-4 mb-4 <?= $i===0?'active':'' ?>" data-bs-toggle="pill" data-bs-target="#tab-pane-<?= $i+1 ?>" type="button">
                        <i class="fa <?= $svcIcons[$i%4] ?> fa-2x me-3"></i>
                        <h4 class="m-0"><?= htmlspecialchars($s['service_name']) ?></h4>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="tab-content w-100">
                    <?php foreach($svcArr as $i => $s): ?>
                    <div class="tab-pane fade <?= $i===0?'show active':'' ?>" id="tab-pane-<?= $i+1 ?>">
                        <div class="row g-4">
                            <div class="col-md-6" style="min-height:350px;">
                                <div class="position-relative h-100">
                                    <img class="position-absolute img-fluid w-100 h-100" src="img/<?= $svcImgs[$i%4] ?>" style="object-fit:cover;" alt="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h3 class="mb-3"><?= htmlspecialchars($s['service_name']) ?></h3>
                                <p class="mb-4"><?= htmlspecialchars($s['description']) ?></p>
                                <p><i class="fa fa-check text-success me-3"></i>Duration: <?= $s['duration_hours'] ?> hour(s)</p>
                                <p><i class="fa fa-check text-success me-3"></i>Category: <?= htmlspecialchars($s['category']) ?></p>
                                <p><i class="fa fa-check text-success me-3"></i>Price: <strong class="text-primary">₹<?= number_format($s['price'],0) ?></strong></p>
                                <a href="<?= isLoggedIn() ? SITE_URL.'/user/book_service.php' : SITE_URL.'/login.php' ?>" class="btn btn-primary py-3 px-5 mt-3">Book This Service<i class="fa fa-arrow-right ms-3"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<?php if ($reviews->num_rows > 0): ?>
<div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="text-center">
            <h6 class="text-primary text-uppercase">// Testimonials //</h6>
            <h1 class="mb-5">Our Clients Say!</h1>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php $active = true; while($r = $reviews->fetch_assoc()): ?>
                        <div class="carousel-item <?= $active ? 'active' : '' ?>">
                            <div class="testimonial-item text-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm" style="width:80px;height:80px;font-size:2rem;color:var(--primary);">
                                    <?= strtoupper(substr($r['full_name'],0,1)) ?>
                                </div>
                                <h5 class="mb-0"><?= htmlspecialchars($r['full_name']) ?></h5>
                                <p class="mb-2">
                                    <?php for($s=1;$s<=5;$s++) echo '<i class="fa fa-star '.($s<=$r['rating']?'text-warning':'text-secondary').'"></i>'; ?>
                                </p>
                                <div class="testimonial-text bg-light text-center p-4 rounded shadow-sm mx-auto" style="max-width: 600px;">
                                    <p class="mb-0 fst-italic">"<?= htmlspecialchars($r['review_text']) ?>"</p>
                                </div>
                            </div>
                        </div>
                        <?php $active = false; endwhile; ?>
                    </div>
                    <?php if ($reviews->num_rows > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-primary rounded-circle" aria-hidden="true" style="padding: 1.5rem;"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-primary rounded-circle" aria-hidden="true" style="padding: 1.5rem;"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Contact Section -->
<div class="container-xxl py-5" id="contact">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Contact Us //</h6>
            <h1 class="mb-5">Get In Touch</h1>
        </div>
        <?php
        $contactSuccess = $contactError = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
            $cName = sanitize($_POST['contact_name']);
            $cEmail = sanitize($_POST['contact_email']);
            $cSubject = sanitize($_POST['contact_subject']);
            $cMessage = sanitize($_POST['contact_message']);
            if (empty($cName) || empty($cEmail) || empty($cSubject) || empty($cMessage)) {
                $contactError = 'Please fill in all fields.';
            } else {
                $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $cName, $cEmail, $cSubject, $cMessage);
                $stmt->execute();
                $contactSuccess = 'Your message has been sent! We will get back to you soon.';
            }
        }
        ?>
        <?php if ($contactSuccess): ?><div class="alert alert-success text-center wow fadeIn"><i class="fa fa-check-circle me-2"></i><?= $contactSuccess ?></div><?php endif; ?>
        <?php if ($contactError): ?><div class="alert alert-danger text-center wow fadeIn"><i class="fa fa-exclamation-circle me-2"></i><?= $contactError ?></div><?php endif; ?>
        <div class="row g-4">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded p-4 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width:50px;height:50px;border-radius:10px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1">Our Office</h5>
                            <p class="mb-0">123 Street, Kalaburagi, Karnataka</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width:50px;height:50px;border-radius:10px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1">Call Us</h5>
                            <p class="mb-0">+91 98765 43210</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width:50px;height:50px;border-radius:10px;">
                            <i class="fa fa-envelope text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="mb-1">Email Us</h5>
                            <p class="mb-0">info@vehserv.com</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                <form method="POST" action="<?= SITE_URL ?>/index.php#contact">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="contactName" name="contact_name" placeholder="Your Name" required>
                                <label for="contactName">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="contactEmail" name="contact_email" placeholder="Your Email" required>
                                <label for="contactEmail">Your Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="contactSubject" name="contact_subject" placeholder="Subject" required>
                                <label for="contactSubject">Subject</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" id="contactMessage" name="contact_message" placeholder="Message" style="height:150px" required></textarea>
                                <label for="contactMessage">Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit" name="contact_submit">
                                Send Message<i class="fa fa-arrow-right ms-3"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
