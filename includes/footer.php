<style>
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
</style>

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