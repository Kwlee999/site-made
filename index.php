<?php
include '../database/config.php';
requireLogin();

$accountName  = $_SESSION['name'] ?? 'User';
$accountEmail = $_SESSION['email'] ?? '';
$accountRole  = $_SESSION['role'] ?? 'user';
$initials     = '';
foreach (explode(' ', trim($accountName)) as $part) {
    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}
$initials = substr($initials, 0, 2);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modern UI Dashboard & Landing Page</title>
  <link rel="stylesheet" href="assets/home.css">
</head>

<body>

  <nav id="navbar">
    <div class="logo">DashboardUI</div>
    <ul class="nav-links">
      <li><a href="#hero1">Home</a></li>
      <li><a href="#hero2">Features</a></li>
      <li><a href="#testimonials">Testimonials</a></li>
      <li><a href="anggota.php">Anggota</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <?php include '../inc/account-nav.php'; ?>
      <?php else: ?>
        <li><a href="../login-error/auth-error.php">Login</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <section class="hero-1" id="hero1">
    <div class="hero-content fade-in">
      <h1>Next-Gen Analytics Dashboard</h1>
      <p>Empower your team with real-time insights, customizable cards, and seamless workflow automation.</p>
      <div class="btn-container">
        <a href="#" class="btn btn-primary">Get Started</a>
        <a href="#" class="btn btn-secondary">Learn More</a>
      </div>
    </div>
  </section>

  <section class="hero-2 fade-in" id="hero2">
    <h2>Dynamic UI Components</h2>
    <p>Flexible layouts designed to adapt to your unique application structure.</p>

    <div class="floating-cards-container">
      <div class="ui-card left">
        <h3>Revenue Growth</h3>
        <p style="font-size:1.8rem; margin:1rem 0; color:var(--primary)">+148%</p>
        <div class="card-skeleton" style="width: 80%;"></div>
        <div class="card-skeleton" style="width: 60%;"></div>
      </div>

      <div class="ui-card center">
        <h3>Active Users</h3>
        <p style="font-size:1.8rem; margin:1rem 0; color:var(--secondary)">24.5k</p>
        <div class="card-skeleton" style="width: 100%;"></div>
        <div class="card-skeleton" style="width: 70%;"></div>
        <div class="card-skeleton" style="width: 40%;"></div>
      </div>

      <div class="ui-card right">
        <h3>Conversion Rate</h3>
        <p style="font-size:1.8rem; margin:1rem 0; color:#10b981">4.2%</p>
        <div class="card-skeleton" style="width: 90%;"></div>
        <div class="card-skeleton" style="width: 50%;"></div>
      </div>
    </div>
  </section>

  <section class="card-section fade-in" id="testimonials">
    <h2 class="section-title">Loved by Innovators</h2>
    <div class="testimonial-grid">
      <div class="testimonial-card">
        <div class="quote">"This interface transformed how our engineering team monitors metrics daily."</div>
        <div class="user-info">
          <div class="user-avatar">AK</div>
          <div class="user-details">
            <h4>Alex Rivera</h4>
            <p>CTO at TechCorp</p>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <div class="quote">"Slick design, fast integration, and the smooth animations are top-tier."</div>
        <div class="user-info">
          <div class="user-avatar" style="background-color: var(--secondary);">SC</div>
          <div class="user-details">
            <h4>Sarah Chen</h4>
            <p>Product Designer</p>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <div class="quote">"The dark theme UI and responsive components saved us weeks of design time."</div>
        <div class="user-info">
          <div class="user-avatar" style="background-color: #10b981;">MB</div>
          <div class="user-details">
            <h4>Marcus Brody</h4>
            <p>Lead Developer</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="marquee-section fade-in">
    <div class="marquee-track">
      <div class="marquee-tile">"Extremely clean dashboard components!"</div>
      <div class="marquee-tile">"The subtle animations make a huge difference."</div>
      <div class="marquee-tile">"Best UI template we have used this year."</div>
      <div class="marquee-tile">"Super responsive and fast performance."</div>
      <div class="marquee-tile">"Extremely clean dashboard components!"</div>
      <div class="marquee-tile">"The subtle animations make a huge difference."</div>
      <div class="marquee-tile">"Best UI template we have used this year."</div>
      <div class="marquee-tile">"Super responsive and fast performance."</div>
    </div>
  </section>

  <footer id="footer">
    <div class="footer-content">
      <div class="footer-brand">
        <div class="logo">DashboardUI</div>
        <p>Building the next generation of web interfaces with modern performance and design.</p>
      </div>

      <div class="footer-column">
        <h4>Product</h4>
        <ul>
          <li><a href="#">Overview</a></li>
          <li><a href="#">Features</a></li>
          <li><a href="#">Solutions</a></li>
          <li><a href="#">Releases</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Press</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>Resources</h4>
        <ul>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Documentation</a></li>
          <li><a href="#">Community</a></li>
          <li><a href="#">Help Center</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>Legal</h4>
        <ul>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Cookie Settings</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      &copy; 2026 DashboardUI Inc. All rights reserved.
    </div>
  </footer>

  <script>
    // 1. Transparent to Solid Navbar on Scroll 
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // 2. Intersection Observer for Scroll Fade-In Animations
    const observerOptions = {
      threshold: 0.15
    };

    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, observerOptions);

    document.querySelectorAll('.fade-in').forEach(element => {
      observer.observe(element);
    });
  </script>
</body>

</html>