<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buy Property - DreamHomes</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url('property-bg.jpg') no-repeat center center/cover;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .form-container {
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      max-width: 500px;
      width: 100%;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #007bff;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    input, textarea, select {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      outline: none;
    }
    input:focus, textarea:focus, select:focus {
      border-color: #007bff;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #007bff;
      border: none;
      color: white;
      font-size: 1.1rem;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Buy Your Property</h2>
    <form action="buy-property.php" method="POST">
      <label for="name">Full Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your full name" required>

      <label for="email">Email Address</label>
      <input type="email" name="email" id="email" placeholder="Enter your email" required>

      <label for="phone">Phone Number</label>
      <input type="text" name="phone" id="phone" placeholder="Enter your phone number" required>

      <label for="property">Property Type</label>
      <select name="property" id="property" required>
        <option value="">-- Select Property --</option>
        <option value="Villa">Villa</option>
        <option value="Apartment">Apartment</option>
        <option value="Plot">Plot</option>
        <option value="Commercial">Commercial</option>
      </select>

      <label for="budget">Budget (in PKR)</label>
      <input type="number" name="budget" id="budget" placeholder="Enter your budget" required>

      <label for="message">Additional Details</label>
      <textarea name="message" id="message" rows="4" placeholder="Enter any additional details"></textarea>

      <button type="submit">Submit Request</button>
    </form>
  </div>
</body>
</html>
