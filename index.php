<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>EduFlow - Digital College Management</title>
  <link rel="icon" href="pro image/log.png.jpeg" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>

  <!-- Header -->
  <header class="site-header">
    <div class="logo-container">
      <img src="pro image/logo (3).png" alt="EduFlow Logo" class="logo" />
      <h1 class="site-title">EDU- FLOW</h1>
    </div>
    <nav class="nav-desktop">
      <a href="#" class="active">Home</a>
      <a href="about.html">About</a>
      <a href="contact.html">Contact</a>
      <a href="login.php">Login</a>



    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-left">
      <p class="hero-pop">We are a creative</p>
      <h2 class="hero-pop">Manage academics, administration, and student services in <span class="highlight">one secure
          platform</span></h2>
      <p class="hero-pop">Transform your vision into reality with EduFlow !!!</p>
      <a href="contact.html" class="btn hero-btn hero-pop">CONTACT</a>
    </div>

    <div class="hero-right">
      <img src="pro image/laptop.webp" alt="Hero Image">
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="container">
      <h2 class="section-title scroll-pop" data-delay="0s">Why Choose EduFlow?</h2>
      <div class="feature-cards">
        <div class="card scroll-pop" data-delay="0.2s">
          <img src="pro image/fee.png" alt="Academics Icon">
          <h3>Receipt Downloads</h3>
          <p>Easily generate Bonafide certificates and view fees status and download receipts.</p>
        </div>
        <div class="card scroll-pop" data-delay="0.4s">
          <img src="pro image/admins.png" alt="Admin Icon">
          <h3>Administration</h3>
          <p>Streamline administration tasks with automated workflows and reports.</p>
        </div>
        <div class="card scroll-pop" data-delay="0.6s">
          <img src="pro image/tick.png" alt="Security Icon">
          <h3>Secure Platform</h3>
          <p>Your data is safe with top-notch security and privacy standards.</p>
        </div>
        <div class="card scroll-pop" data-delay="0.8s">
          <img src="pro image/stu.png" alt="Student Icon">
          <h3>Student Services</h3>
          <p>Provide students with tools for attendance, grades, and communication.</p>
        </div>
      </div>
    </div>
  </section>
  <section class="about-section scroll-pop" data-delay="0s">
    <div class="about-left">
      <h2 class="about-title">About Us<i class="fa-solid fa-hand-point-right"></i></h2>
      <div class="about-image"> <img src="pro image/ab.png" alt="About EduFlow"> </div>
    </div>
    <div class="about-right">
      <h3 class="about-heading">GET TO KNOW ABOUT EDUVATE..!</h3>
      <p> EduFlow is a <b> Complete College Workflow Automation System</b> designed to simplify and digitize everyday
        campus activities. From admissions to academics, fees to faculty management – EduFlow ensures a smooth and
        efficient digital experience. </p>
      <p> With EduFlow, colleges can save time, reduce paperwork, and provide a modern platform for students, staff, and
        administrators. </p> <a href="about.html" class="about-btn">Learn More</a>
    </div>
  </section>


  <!-- Footer -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-logo">
        <img src="pro image/logo (3).png" alt="EduFlow Logo" />
      </div>
      <div class="footer-links">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#" class="active">Home</a></li>
          <li><a href="about.html">About Us</a></li>
          <li><a href="contact.html">Contact</a></li>
          <li><a href="#">Blog</a></li>
        </ul>
      </div>
      <div class="footer-contact">
        <h3>Contact Us</h3>
        <p><i class="fas fa-envelope"></i> info@eduflow.com</p>
        <p><i class="fas fa-phone"></i> +91 1234567890</p>
        <p><i class="fas fa-map-marker-alt"></i> 123, EduFlow Street, City</p>
      </div>
      <div class="footer-social">
        <h3>Follow Us</h3>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 EduFlow. All rights reserved.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script>
    // Hero animation on page load
    window.addEventListener('DOMContentLoaded', () => {
      const heroItems = document.querySelectorAll('.hero-pop');
      heroItems.forEach(el => el.style.animationPlayState = 'running');
    });

    // Scroll animation for features
    const scrollElements = document.querySelectorAll('.scroll-pop');

    const elementInView = (el, offset = 0) => {
      const elementTop = el.getBoundingClientRect().top;
      return elementTop <= (window.innerHeight - offset);
    };

    const displayScrollElement = (el) => {
      const delay = el.dataset.delay || '0s';
      el.style.transitionDelay = delay;
      el.classList.add('visible');
    };

    const handleScrollAnimation = () => {
      scrollElements.forEach(el => {
        if (elementInView(el, 100) && !el.classList.contains('visible')) {
          displayScrollElement(el);
        }
      });
    };

    window.addEventListener('scroll', handleScrollAnimation);
    window.addEventListener('load', handleScrollAnimation);
  </script>

</body>

</html>