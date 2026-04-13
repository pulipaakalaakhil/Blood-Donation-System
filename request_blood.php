<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Request Blood</title>
</head>
<body>
  <form method="POST" action="save_request.php">
    <h2>Request Blood</h2>
    <input type="text" name="requester_name" placeholder="Your Name" required>
    <select name="blood_group" required>
      <option value="">Select Blood Group</option>
      <option>O+</option><option>O-</option>
      <option>A+</option><option>A-</option>
      <option>B+</option><option>B-</option>
      <option>AB+</option><option>AB-</option>
    </select>
    <input type="text" name="city" placeholder="City" required>
    <input type="submit" value="Request Blood">
  </form>
</body>
</html>
