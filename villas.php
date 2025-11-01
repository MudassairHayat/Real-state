<?php
// Future me yahan database se villas fetch karne ka code likha ja sakta hai
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Villas - DreamHomes</title>
  <link rel="stylesheet" href="style3.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo">DreamHomes</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="villas.php" class="active">Villas</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="login.php">Login</a></li>
      <li><a href="signup.php" class="btn-nav">Signup</a></li>
    </ul>
  </nav>

  <!-- Villas Section -->
  <section class="properties">
    <h2 class="section-title">Available Villas</h2>
    <div class="property-grid">
      <div class="property-card reveal">
        <img src="villas/10 (10).jpg" alt="Villa 1">
        <h3>Beachfront Luxury Villa</h3>
        <p>$2,000,000 · Malibu</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/10 (9).jpg" alt="Villa 2">
        <h3>Modern Glass Villa</h3>
        <p>$1,500,000 · Miami</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/10 (8).jpg" alt="Villa 3">
        <h3>Mountain View Villa</h3>
        <p>$1,100,000 · Denver</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/10 (14).jpg" alt="Villa 4">
        <h3>Classic Hill Villa</h3>
        <p>$1,300,000 · Denver</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/outdoor-deck.jpg" alt="Villa 5">
        <h3>Outdoor Deck Villa</h3>
        <p>$1,250,000 · Denver</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/10 (2).jpg" alt="Villa 6">
        <h3>Family Villa</h3>
        <p>$1,000,000 · Denver</p>
      </div>
      <div class="property-card reveal">
        <img src="villas/10 (3).jpg" alt="Villa 7">
        <h3>Luxury Hill Villa</h3>
        <p>$1,400,000 · Denver</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p>© <?php echo date("Y"); ?> DreamHomes Real Estate. All rights reserved.</p>
  </footer>
</body>
</html>
