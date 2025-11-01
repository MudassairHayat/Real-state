<?php
include 'conn.php'; // sahi file ka naam lagaya

if (isset($_POST['signup'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Password match check
    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Password hashing for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user (name, email, password) VALUES ('$name', '$email', '$hashed_password')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Signup successful!');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup - DreamHomes</title>
  <link rel="stylesheet" href="style4.css">
  <style>
    .password-field {
      position: relative;
      margin-bottom: 10px;
    }
    .password-field input {
      width: 100%;
      padding-right: 40px; /* space for eye button */
    }
    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 14px;
      color: #555;
    }
    .suggestion, .strength {
      font-size: 0.9rem;
      margin-top: 5px;
      display: none; /* by default hidden */
    }
    .suggestion {
      color: green;
      cursor: pointer;
    }
    .strength.weak { color: red; }
    .strength.medium { color: white; }
    .strength.strong { color: green; }
  </style>
</head>
<body>
  <section class="form-container">
    <h2>Signup</h2>
    <form action="signup.php" method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>

      <!-- Password with toggle -->
      <div class="password-field">
        <input type="password" id="password" name="password" placeholder="Password" required>
        <span class="toggle-password" onclick="togglePassword('password')">👁</span>
      </div>
      <div class="suggestion" id="suggestedPassword"></div>
      <div class="strength" id="passwordStrength"></div>

      <!-- Confirm Password with toggle -->
      <div class="password-field">
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        <span class="toggle-password" onclick="togglePassword('confirm_password')">👁</span>
      </div>

      <button type="submit" name="signup">Signup</button>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
  </section>

  <script>
    // Show/Hide toggle
    function togglePassword(id) {
      const input = document.getElementById(id);
      input.type = (input.type === "password") ? "text" : "password";
    }

    // Generate Strong Password
    function generatePassword(length = 10) {
      const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()";
      let password = "";
      for (let i = 0; i < length; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      return password;
    }

    const suggestionBox = document.getElementById("suggestedPassword");
    const strengthText = document.getElementById("passwordStrength");
    const passwordInput = document.getElementById("password");
    const confirmInput = document.getElementById("confirm_password");

    // Show suggestion & strength meter on focus
    passwordInput.addEventListener("focus", function () {
      suggestionBox.style.display = "block";
      strengthText.style.display = "block";
      if (!suggestionBox.innerHTML) {
        const suggestedPass = generatePassword();
        suggestionBox.innerHTML = "Suggested Strong Password: <b>" + suggestedPass + "</b> (Click to use)";
        suggestionBox.onclick = function () {
          passwordInput.value = suggestedPass;
          confirmInput.value = suggestedPass;
          checkStrength(suggestedPass);
        };
      }
    });

    // Password Strength Checker
    passwordInput.addEventListener("input", function () {
      checkStrength(passwordInput.value);
    });

    function checkStrength(password) {
      let strength = "";
      let strengthClass = "";

      if (password.length < 6) {
        strength = "Weak";
        strengthClass = "weak";
      } else if (password.match(/[A-Z]/) && password.match(/[0-9]/) && password.length >= 10) {
        strength = "Strong";
        strengthClass = "strong";
      } else {
        strength = "Medium";
        strengthClass = "medium";
      }

      strengthText.textContent = "Password Strength: " + strength;
      strengthText.className = "strength " + strengthClass;
    }
  </script>
</body>
</html>

