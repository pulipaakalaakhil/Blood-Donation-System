<!DOCTYPE html>
<html>
<head>
  <title>Donor Registration - Step 1</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      background-color: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 400px;
    }

    h2 {
      text-align: center;
      color: #d9534f;
      margin-bottom: 25px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }

    input[type="submit"] {
      background-color: #d9534f;
      color: white;
      border: none;
      cursor: pointer;
      font-size: 16px;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #c9302c;
    }

    .error {
      color: red;
      font-size: 13px;
      margin-top: -8px;
      margin-bottom: 8px;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Step 1: Donor Registration</h2>
    <form method="POST" action="upload_proof.php" onsubmit="validateAge(event)">
      <input type="text" name="full_name" placeholder="Full Name" required>
      <input type="number" name="age" id="ageInput" placeholder="Age (18+)" required>
      <div id="ageError" class="error"></div>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
      </select>
      <select name="blood_group" required>
        <option value="">Select Blood Group</option>
        <option>O+</option><option>O-</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
      </select>
      <input type="text" name="phone_number" placeholder="Phone (10 digits)" pattern="\d{10}" required>
      <input type="text" name="city" placeholder="City" required>
      
      <!-- ✅ New Pincode Field -->
      <input type="text" name="pincode" placeholder="Pincode (6 digits)" pattern="\d{6}" required>

      <input type="submit" value="Next">
    </form>
  </div>

  <script>
    function validateAge(event) {
      const age = document.getElementById("ageInput").value;
      const error = document.getElementById("ageError");
      if (age < 18) {
        error.textContent = "Age must be 18+";
        event.preventDefault();
      } else {
        error.textContent = "";
      }
    }
  </script>

</body>
</html>
