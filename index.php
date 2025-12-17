<?php 
require 'includes/db_connect.php'; 

//msg send logic
if(isset($_POST['send_msg'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if($conn->query($sql)){
        header("Location: index.php?status=success#contact");
        exit(); 
    } else {
        header("Location: index.php?status=error#contact");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PowerFit Gym | Elite Fitness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
 
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-dumbbell text-danger"></i> POWER<span class="text-danger">FIT</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#trainers">Trainers</a></li>
        <li class="nav-item"><a class="nav-link" href="#packages">Membership</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item">
            <a href="join.php" class="btn btn-primary-custom ms-3">Join Now</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<section id="home" class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h5 class="text-uppercase text-danger mb-3" style="letter-spacing: 2px;">Welcome to PowerFit</h5>
                <h1 class="display-3 fw-bold text-white mb-4">FORGE YOUR BODY <br> <span class="text-danger">SHAPE YOUR LEGEND</span></h1>
                <p class="lead text-light mb-4" style="opacity: 0.9;">Stop dreaming, start grinding. Join the elite community of fitness enthusiasts today.</p>
                <a href="join.php" class="btn btn-primary-custom btn-lg me-3">Start Membership</a>
            </div>
        </div>
    </div>
</section>

<div class="bg-black py-4 border-bottom border-secondary">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-2">
                <h3 class="text-white mb-0">500+</h3>
                <small class="text-white-50">Active Members</small>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <h3 class="text-white mb-0">20+</h3>
                <small class="text-white-50">Expert Trainers</small>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <h3 class="text-white mb-0">50+</h3>
                <small class="text-white-50">Machines</small>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <h3 class="text-white mb-0">100%</h3>
                <small class="text-white-50">Satisfaction</small>
            </div>
        </div>
    </div>
</div>

<section id="about" class="py-5" style="background-color: #0f0f0f;">
    <div class="container py-5">
        <div class="row align-items-center">
            
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="about-img-holder position-relative">
                    <img src="images/07.jpg" class="img-fluid w-100" style="object-fit: cover; border-radius: 5px; filter: brightness(0.8);">
                    
                    <div class="experience-badge">
                        <h2 class="mb-0 fw-bold">10+</h2>
                        <span class="small text-uppercase">Years of<br>Excellence</span>
                    </div>
                    
                    <div class="about-border-outline"></div>
                </div>
            </div>

            <div class="col-lg-6 ps-lg-5">
                <h5 class="text-danger text-uppercase ls-2">Who We Are</h5>
                <h2 class="text-white display-5 fw-bold mb-4 font-oswald">WE ARE MORE THAN <br> JUST A GYM</h2>
                <p class="text-secondary mb-4 leading-relaxed">
                    We are a community dedicated to physical and mental strength. Whether you are a beginner or a pro athlete, PowerFit provides the environment, equipment, and expert guidance you need to crush your goals.
                </p>

                <div class="row mt-4">
                    <div class="col-md-6 mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-dumbbell fa-2x text-danger"></i>
                            </div>
                            <div>
                                <h5 class="text-white font-oswald mb-1">Modern Equipment</h5>
                                <p class="text-secondary small mb-0">High-end machines for every muscle group.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-users fa-2x text-danger"></i>
                            </div>
                            <div>
                                <h5 class="text-white font-oswald mb-1">Expert Trainers</h5>
                                <p class="text-secondary small mb-0">Certified coaches to guide your journey.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-heartbeat fa-2x text-danger"></i>
                            </div>
                            <div>
                                <h5 class="text-white font-oswald mb-1">Health Plans</h5>
                                <p class="text-secondary small mb-0">Customized diet and workout plans.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-clock fa-2x text-danger"></i>
                            </div>
                            <div>
                                <h5 class="text-white font-oswald mb-1">Flexible Time</h5>
                                <p class="text-secondary small mb-0">Open early and close late for you.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="#packages" class="btn btn-outline-danger mt-3 px-4 py-2 rounded-0">VIEW PACKAGES</a>
            </div>

        </div>
    </div>
</section>

<section id="trainers" class="py-5" style="background-color: #050505;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="text-danger">EXPERT COACHES</h5>
            <h2 class="section-title text-white">MEET OUR TEAM</h2>
        </div>
        
        <div class="row g-4">
            <?php
            $sql = "SELECT * FROM trainers LIMIT 6"; // Showing 6 trainers
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="trainer-card">
                            <div class="trainer-img">
                                <img src="uploads/<?php echo $row['image']; ?>" alt="Trainer">
                            </div>
                            <div class="trainer-info">
                                <h4 class="text-white mb-1"><?php echo $row['name']; ?></h4>
                                <p class="text-danger mb-0 text-uppercase fw-bold small"><?php echo $row['specialty']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p class='text-center text-white'>No trainers added yet.</p>";
            }
            ?>
        </div>
    </div>
</section>

<section id="packages" class="py-5" style="background: #0a0a0a;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="text-danger">MEMBERSHIP PLANS</h5>
            <h2 class="section-title text-white">CHOOSE YOUR PATH</h2>
        </div>

        <div class="row justify-content-center">
            <?php
            $sql = "SELECT * FROM packages";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card p-4 text-center h-100" style="background: #151515; border: 1px solid #333; color: white;">
                            <h4 class="text-white mb-3"><?php echo $row['package_name']; ?></h4>
                            <h2 class="text-danger fw-bold mb-2">Rs. <?php echo number_format($row['price']); ?></h2>
                            <p class="text-white-50 mb-4"><?php echo $row['duration']; ?></p>
                            <hr class="border-secondary">
                            <p class="small text-secondary"><?php echo $row['features']; ?></p>
                            <a href="join.php?package=<?php echo $row['id']; ?>" class="btn btn-outline-light w-100 mt-auto" style="border-radius:0;">Select Plan</a>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<section id="gallery" class="py-5" style="background-color: #000;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="text-danger">OUR ATMOSPHERE</h5>
            <h2 class="section-title text-white">INSIDE POWERFIT</h2>
        </div>
        <div class="row g-3">
            <?php
            $sql = "SELECT * FROM gallery ORDER BY id DESC LIMIT 8";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-3 col-6">
                        <div class="gallery-item">
                            <img src="uploads/gallery/<?php echo $row['image']; ?>" alt="<?php echo $row['category']; ?>">
                        </div>
                    </div>
                    <?php
                }
            } else { echo "<p class='text-center text-white'>No images yet.</p>"; }
            ?>
        </div>
    </div>
</section>

<section id="reviews" class="py-5" style="background-color: #0a0a0a;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="text-danger">SUCCESS STORIES</h5>
            <h2 class="section-title text-white">MEMBER REVIEWS</h2>
        </div>
        <div class="row">
            <?php
            $sql = "SELECT * FROM testimonials ORDER BY id DESC LIMIT 3";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="p-4 h-100" style="background: #151515; border-radius: 10px; border: 1px solid #333;">
                            <div class="text-danger mb-3"><i class="fas fa-quote-left fa-2x"></i></div>
                            <p class="text-light mb-4 fst-italic">"<?php echo $row['review']; ?>"</p>
                            <div class="d-flex align-items-center">
                                <img src="uploads/testimonials/<?php echo $row['image']; ?>" class="rounded-circle border border-danger me-3" width="50" height="50" style="object-fit:cover;">
                                <div>
                                    <h5 class="text-white mb-0 small"><?php echo $row['name']; ?></h5>
                                    <div class="text-danger small"><?php for($i=0; $i<$row['rating']; $i++) { echo '<i class="fas fa-star"></i>'; } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else { echo "<p class='text-center text-white'>No reviews yet.</p>"; }
            ?>
        </div>
    </div>
</section>

<section id="contact" class="py-5" style="background: #000;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <h5 class="text-danger">GET IN TOUCH</h5>
                <h2 class="text-white display-5 fw-bold mb-4">CONTACT US</h2>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger text-white p-3 rounded-circle me-3"><i class="fas fa-map-marker-alt fa-lg"></i></div>
                    <div><h5 class="text-white mb-0">Location</h5><small class="text-secondary">123, Galle Road, Matara.</small></div>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger text-white p-3 rounded-circle me-3"><i class="fas fa-envelope"></i></div>
                    <div><h5 class="text-white mb-0">Location</h5><small class="text-secondary">PowerFitMatara@gmail.com</small></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card p-4" style="background: #151515; border: 1px solid #333;">
                    <?php
                    if(isset($_GET['status']) && $_GET['status'] == 'success') {
                        echo "<div class='alert alert-success alert-dismissible fade show'>Message Sent Successfully! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
                    }
                    if(isset($_GET['status']) && $_GET['status'] == 'error') {
                        echo "<div class='alert alert-danger'>Error sending message.</div>";
                    }
                    ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="text-white small mb-1">Your Name</label>
                            <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="text-white small mb-1">Your Email</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="text-white small mb-1">Message</label>
                            <textarea name="message" rows="4" class="form-control bg-dark text-white border-secondary" required></textarea>
                        </div>
                        <button type="submit" name="send_msg" class="btn btn-primary-custom w-100">SEND MESSAGE</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-section">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="index.php" class="footer-logo">POWER<span class="text-danger">FIT</span></a>
                <p class="small pe-4">
                    Join the elite community of fitness enthusiasts. We provide world-class equipment, expert trainers, and a motivating atmosphere to help you reach your goals.
                </p>
                <div class="mt-4">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-heading">Quick Links</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php"><i class="fas fa-angle-right me-2 small"></i>Home</a></li>
                    <li><a href="index.php#about"><i class="fas fa-angle-right me-2 small"></i>About Us</a></li>
                    <li><a href="index.php#packages"><i class="fas fa-angle-right me-2 small"></i>Membership</a></li>
                    <li><a href="index.php#trainers"><i class="fas fa-angle-right me-2 small"></i>Trainers</a></li>
                    <li><a href="join.php"><i class="fas fa-angle-right me-2 small"></i>Join Now</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="footer-heading">Opening Hours</h5>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2 d-flex justify-content-between">
                        <span>Monday - Friday:</span>
                        <span class="text-white">5:00 AM - 10:00 PM</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span>Saturday:</span>
                        <span class="text-white">6:00 AM - 8:00 PM</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span>Sunday:</span>
                        <span class="text-white">Closed</span>
                    </li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="footer-heading">Find Us</h5>
                <div class="d-flex mb-3">
                    <i class="fas fa-map-marker-alt text-danger mt-1 me-3"></i>
                    <span class="small">123, Galle Road,<br>Colombo 04, Sri Lanka</span>
                </div>
                <div class="d-flex mb-3">
                    <i class="fas fa-phone-alt text-danger mt-1 me-3"></i>
                    <span class="small">+94 11 234 5678</span>
                </div>
                <div class="d-flex mb-3">
                    <i class="fas fa-envelope text-danger mt-1 me-3"></i>
                    <span class="small">info@powerfit.lk</span>
                </div>
            </div>

        </div>
    </div>

    <div class="copyright-area text-center">
        <div class="container">
            <p class="mb-0 text-secondary">
                &copy; <?php echo date('Y'); ?> <strong class="text-white">PowerFit Gym</strong>. All Rights Reserved. 
                <span class="d-none d-sm-inline">| Designed for Greatness.</span>
            </p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   
<script>
    
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href.split("?")[0]);
    }

    // time eka set krnwa alert ek auto nethiwenn (optional)
    setTimeout(function() {
        let alertBox = document.querySelector('.alert');
        if(alertBox) {
            let alert = new bootstrap.Alert(alertBox);
            alert.close();
        }
    }, 4000); // 4000ms = 4 seconds

</script>
</body>
</html>

   <style>
        
        :root {
            --primary-color: #E50914; 
            --dark-bg: #0a0a0a;      
            --card-bg: #151515;       
            --text-light: #e0e0e0;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.95) !important;
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }
        .navbar-brand {
            color: #fff !important;
            font-size: 1.8rem;
            font-weight: bold;
        }
        .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: 0.3s;
            margin-right: 15px;
        }
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        .btn-primary-custom {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 700;
            padding: 10px 30px;
            border-radius: 0;
            border: none;
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-primary-custom:hover {
            background-color: #fff;
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(to right, rgba(0, 0, 0, 0.58), rgba(0, 0, 0, 0.33)), url('images/08.jpg'); /* Add your image */
            background-size: cover;
            background-position: center;
            height: 95vh;
            display: flex;
            align-items: center;
        }

        /* About Section Styles */
        .about-img-holder {
        z-index: 1;
         }
        .experience-badge {
            position: absolute;
           bottom: 30px;
           left: -20px;
           background-color: var(--primary-color); /* Red */
           color: white;
           padding: 20px 30px;
           text-align: center;
           box-shadow: 0 10px 30px rgba(0,0,0,0.5);
           z-index: 2;
        }

        .about-border-outline {
           position: absolute;
           top: 20px;
           left: 20px;
           width: 100%;
           height: 100%;
           border: 5px solid #333;
           z-index: -1; /* Behind the image */
        }

        .ls-2 { letter-spacing: 2px; }
        .leading-relaxed { line-height: 1.8; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
    
        /* Responsive adjustment for badge */
    

        /* Section Titles */
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 50px;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            margin: 10px auto 0;
        }

        /* Trainer Cards (Floating Style) */
        .trainer-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            height: 400px;
            background: #000;
        }
        .trainer-img { height: 100%; width: 100%; }
        .trainer-img img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.5s ease;
            /*filter: grayscale(100%);*/
        }
        .trainer-card:hover .trainer-img img {
            transform: scale(1.1);
            filter: grayscale(0%);
        }
        .trainer-info {
            position: absolute; bottom: -80px; left: 0; width: 100%;
            padding: 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            text-align: center;
            transition: bottom 0.4s ease;
        }
        .trainer-card:hover .trainer-info { bottom: 0; }

        /* Gallery Styles */
        .gallery-item {
            position: relative; overflow: hidden; border-radius: 5px;
            height: 250px; border: 1px solid #222;
        }

        .gallery-item img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.5s ease; filter: brightness(0.7);
        }

        .gallery-item:hover img { transform: scale(1.1); filter: brightness(1); }

            /* Footer Styles */
       .footer-section {
            background-color: #111;
            color: #b0b0b0;
            font-family: 'Poppins', sans-serif;
            border-top: 3px solid #E50914; /* Red Top Border */
            padding-top: 60px;
        }
        .footer-logo {
            font-family: 'Oswald', sans-serif;
            font-size: 2rem;
            color: #fff;
            text-transform: uppercase;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }

        .footer-heading {
           color: #fff;
           font-family: 'Oswald', sans-serif;
           text-transform: uppercase;
           margin-bottom: 20px;
           font-size: 1.2rem;
           letter-spacing: 1px;
        }

        /* Link Hover Effects */
        .footer-links li {
           margin-bottom: 10px;
        }

        .footer-links a {
           color: #b0b0b0;
           text-decoration: none;
           transition: 0.3s;
           display: inline-block;
        }

        .footer-links a:hover {
           color: #E50914;
           transform: translateX(5px); /* Slide Right Effect */
        }

        /* Social Icons */
        .social-icon {
           width: 40px;
           height: 40px;
           background: #222;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           border-radius: 50%;
           color: #fff;
           margin-right: 10px;
           transition: 0.3s;
           text-decoration: none;
        }
        .social-icon:hover {
           background: #E50914;
           color: #fff;
           transform: translateY(-3px);
        }

        /* Copyright Area */
        .copyright-area {
           background: #000;
           padding: 20px 0;
           margin-top: 50px;
           border-top: 1px solid #222;
           font-size: 0.9rem;
        }

         @media (max-width: 768px) {
           .experience-badge {
               left: 0;
               bottom: 0;
            }
           .about-border-outline {
               display: none; /* Hide outline on mobile for cleaner look */
            }
        }
        
    </style>