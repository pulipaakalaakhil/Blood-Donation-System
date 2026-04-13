<!DOCTYPE html>
<html>
<head>
  <title>Search Blood Donors</title>
  <style>
    body {
      font-family: Arial;
      background: #f0f0f0;
      padding: 40px;
    }

    .container {
      background: white;
      padding: 30px;
      width: 400px;
      margin: auto;
      border-radius: 8px;
      box-shadow: 0 0 10px #ccc;
    }

    h2 {
      text-align: center;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
    }

    button {
      padding: 10px 20px;
      background-color: #d9534f;
      color: white;
      border: none;
      cursor: pointer;
      border-radius: 5px;
      width: 100%;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Search Blood Donors</h2>
  <form method="GET" action="match_donors.php">
    <label for="blood_group">Blood Group:</label>
    <select name="blood_group" id="blood_group" required>
      <option value="">Select Blood Group</option>
      <option>O+</option><option>O-</option>
      <option>A+</option><option>A-</option>
      <option>B+</option><option>B-</option>
      <option>AB+</option><option>AB-</option>
    </select>

    <label for="city">City:</label>
    <input type="text" name="city" id="city" placeholder="Enter City" required>

    <button type="submit">Search</button>
  </form>
</div>

</body>
</html>
