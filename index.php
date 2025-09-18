<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLMUN Online Ordering & Inventory System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/popup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
</head>

<body>
    <!-- Navbar -->
    <header>
        <div class="logo">PLMUN</div>
        <nav>
            <ul id="menu">
                <li><a href="#hero">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#" onclick="openModal()">Contact</a></li>
                <li><a href="#" onclick="openLogin()"><i class="ri-user-3-line"></i></a></li>
            </ul>
        </nav>
        <div class="menu">
            <a href="#" onclick="openModal()" class="header-contact"><i class="ri-phone-line"></i></a>
            <a href="#" class="profile-login" onclick="openLogin()"><i class="ri-user-3-line"></i></a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div>
            <h1>PLMUN School Products</h1>
            <p>Streamline your academic document requests and school supply orders with AI-driven inventory management.
            </p>
            <button class="cta-btn" onclick="openSignup()">Get Started <i class="ri-arrow-right-line"></i></button>
        </div>
        <div>
            <img src="img/ss.png" alt="Hero Image">
        </div>
    </section>

    <!-- About -->
    <section class="about" id="about">
        <h2>About Us</h2>
        <p>
            <strong>PLMUN School Products </strong>is the official online platform of Pamantasan ng Lungsod ng
            Muntinlupa (PLMun) for students, faculty, and staff to conveniently order school supplies, uniforms, and
            academic documents. This system is designed to improve efficiency, accessibility, and service delivery to
            the PLMun community.
        </p>
    </section>

    <!-- Features -->
    <section class="features" id="features">
        <h2>Features</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="ri-shopping-cart-line"></i>
                <h3>Easy Ordering</h3>
                <p>Browse and purchase school-related products online.</p>
            </div>
            <div class="feature-card">
                <i class="ri-file-text-line"></i>
                <h3>Document Requests</h3>
                <p>Securely order academic documents such as transcripts, certificates, and forms.</p>
            </div>
            <div class="feature-card">
                <i class="ri-calendar-check-line"></i>
                <h3>Fast Processing</h3>
                <p>Automated system for efficient request handling.</p>
            </div>
            <div class="feature-card">
                <i class="ri-shield-check-line"></i>
                <h3>Secure Login</h3>
                <p>Students and staff can access via personal accounts.</p>
            </div>
        </div>
    </section>

    <!-- Get Started Section -->
    <section class="get-start">
        <h2>Ready to experience smart ordering?</h2>
        <p>Join PLMUN’s Online Ordering and Inventory Management System today and make school transactions faster and
            easier.</p>
        <button class="cta-btn" onclick="openSignup()">Get Started Now</button>
    </section>

    <!-- Contact Modal -->
    <div class="modal" id="contactModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>Contact Us</h2>
            <form>
                <input type="text" placeholder="Your Name" required>
                <input type="email" placeholder="Your Email" required>
                <textarea rows="4" placeholder="Your Message"></textarea>
                <button type="submit" class="contact-btn">Send</button>
            </form>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="signup-modal" id="signupModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeSignup()">&times;</span>
            <h2>Student Sign Up</h2>
            <form id="signupForm" method="POST" enctype="multipart/form-data">
                <input type="text" name="student_id" placeholder="Student ID" required>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="contact" placeholder="Contact Number">
                <input type="text" name="course" placeholder="Course" required>
                <div style="position: relative; margin-bottom: 10px;">
                    <input type="password" id="create_password" name="password" placeholder="Create Password" required />
                    <button class="togglePasswordBtn" type="button" onclick="togglePassword('create_password', this)">
                        <i class="ri-eye-off-line"></i>
                    </button>
                </div>

                <!-- Confirm Password Field with Show/Hide Button -->
                <div style="position: relative; margin-bottom: 10px;">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required />
                    <button class="togglePasswordBtn" type="button" onclick="togglePassword('confirm_password', this)">
                        <i class="ri-eye-off-line"></i>
                    </button>
                </div>
                <button type="submit" class="btn-sign">Sign Up</button>
            </form>
            <p><a href="#" onclick="openLogin(); closeSignup()" class="signupbtn">Already have an account? Login</a></p>
        </div>
    </div>

     <!-- Login Modal -->
    <div id="loginModal" class="login-modal">
        <div class="modal-content">
            <span class="login-close-btn" onclick="closeLogin()">&times;</span>
            <h2>Student Login</h2>
            <form id="loginForm" enctype="multipart/form-data">
                <input type="text" name="student_id" placeholder="Student Number" required />
                <div style="position: relative; margin-bottom: 10px;">
                    <input type="password" id="login_password" name="password" placeholder="Password" required />
                    <button class="togglePasswordBtn" type="button" onclick="togglePassword('login_password', this)">
                        <i class="ri-eye-off-line"></i>
                    </button>
                </div>
                <p><a href="#" onclick="openForgotPasswordModal()" class="forgotpass">Forgot Password?</a></p>
                <button class="btn-sign" type="submit" name="login">Login</button>
                <p><a href="#" onclick="openSignup(); closeLogin()" class="signupbtn">Don't have an account? Sign Up</a></p>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal-alert" style="display:none;">
        <div class="modal-content-alert-success">
            <i class="ri-checkbox-circle-line"></i>
            <p>Registration successful!</p>
        </div>
    </div>

    <!-- Error Modal -->
    <div id="errorModal" class="modal-alert" style="display:none;">
        <div class="modal-content-alert-error">
            <i class="ri-error-warning-line"></i> 
            <p>Something went wrong. Please try again.</p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="copy">
            &copy; 2025 PLMUN. All Rights Reserved.
        </div>
        <div class="social">
            <a href="#"><i class="ri-facebook-circle-line"></i></a>
            <a href="#"><i class="ri-twitter-x-line"></i></a>
            <a href="#"><i class="ri-instagram-line"></i></a>
        </div>
    </footer>

<script src="js/showpass.js"></script>
<script src="js/modal.js"></script>
<script src="js/login.js"></script>
<script src="js/signup.js"></script>
</body>
</html>