<?php
// Aap yahan future me dynamic code likh sakte ho (e.g. database, login system)
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DreamHomes Real Estate</title>
  <link rel="stylesheet" href="style3.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo">DreamHomes</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="villas.php">Villas</a></li>
      <li><a href="contact.php">Contact</a></li>
       <li><a href="#" id="openModal" class="btn-buy">Buy Property</a></li>
      <li><a href="login.php">Login</a></li>
      <li><a href="signup.php" class="btn-nav">Signup</a></li>
    </ul>
  </nav>

  <!-- Hero Section -->
  <header class="hero">
    <div class="hero-content">
      <h1>Find Your Dream Home</h1>
      <p>Luxury apartments, villas, and houses at the best locations.</p>
      <a href="villas.php" class="btn">Browse Villas</a>
    </div>
  </header>

  <!-- New Section Under Hero -->
  <section class="offers">
    <h2 class="section-title">Exclusive Offers</h2>
    <div class="offers-grid">
      <div class="offer-card">
        <img src="villas/7.jpg" alt="Offer 1">
        <h3>City Penthouse</h3>
        <p>$650,000 · San Francisco</p>
      </div>
      <div class="offer-card">
        <img src="villas/8.jpg" alt="Offer 2">
        <h3>Country Cottage</h3>
        <p>$280,000 · Texas</p>
      </div>
      <div class="offer-card">
        <img src="villas/10 (10).jpg" alt="Offer 3">
        <h3>Luxury Mansion</h3>
        <p>$2,500,000 · Beverly Hills</p>
      </div>
    </div>
  </section>

  <!-- Properties Section -->
  <section id="properties" class="properties">
    <h2 class="section-title">Featured Properties</h2>
    <div class="property-grid">
      <div class="property-card reveal">
        <img src="villas/2.jpg" alt="House 1">
        <h3>Modern Villa</h3>
        <p>$850,000 · Los Angeles</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/3.jpg" alt="House 2">
        <h3>Luxury Apartment</h3>
        <p>$450,000 · New York</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/10 (1).jpg" alt="House 3">
        <h3>Family House</h3>
        <p>$300,000 · Chicago</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/6.jpg" alt="House 4">
        <h3>Beachfront Villa</h3>
        <p>$1,200,000 · Miami</p>
      </div>
    </div>
  </section>

  <!-- Complete Footer -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-column">
        <h3>About DreamHomes</h3>
        <p>We provide luxury villas, apartments, and houses in prime locations worldwide. Helping you find your dream home is our passion.</p>
      </div>
      <div class="footer-column">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="villas.php">Villas</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Contact Us</h3>
        <p>Email: <a href="mailto:sanwalsipra91@gmail.com">sanwalsipra91@gmail.com</a></p>

        <p>Phone: +1 234 567 890</p>
        <p>Location: Los Angeles, USA</p>
      </div>
      <div class="footer-column">
        <h3>Follow Us</h3>
        <p>
          <a href="#">Facebook</a> · 
          <a href="#">Instagram</a> · 
          <a href="#">Twitter</a>
        </p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?php echo date("Y"); ?> DreamHomes Real Estate. All rights reserved.</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
