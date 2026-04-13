<?php
include("db.php");

$group = $_GET['blood_group'] ?? '';
$city = $_GET['city'] ?? '';
$result = $conn->query("SELECT * FROM users WHERE blood_group='$group' AND city='$city'");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Matching Donors</title>
  <style>
    body {
      font-family: Arial;
      background: #f9f9f9;
      padding: 30px;
      text-align: center;
    }
    .donor-card {
      background: #fff;
      padding: 20px;
      margin: 15px auto;
      border-radius: 8px;
      box-shadow: 0 0 10px #ccc;
      width: 500px;
      text-align: left;
    }
    .request-btn, .group-btn {
      margin-top: 10px;
      background-color: #5cb85c;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 5px;
      cursor: pointer;
    }
    .group-btn {
      background-color: #0275d8;
    }
  </style>
</head>
<body>

<h2>Matching Donors for <?= htmlspecialchars($group) ?> in <?= htmlspecialchars($city) ?></h2>

<?php
$donors = [];
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    if (!filter_var($row['email'], FILTER_VALIDATE_EMAIL)) continue;
    $donors[] = $row;

    echo "<div class='donor-card'>";
    echo "<p><strong>Name:</strong> {$row['full_name']}</p>";
    echo "<p><strong>Age:</strong> {$row['age']}</p>";
    echo "<p><strong>Email:</strong> {$row['email']}</p>";
    echo "<p><strong>Phone:</strong> {$row['phone_number']}</p>";
    echo "<p><strong>City:</strong> {$row['city']}</p>";
    echo "<p><strong>Gender:</strong> {$row['gender']}</p>";
    echo "<p><strong>Blood Group:</strong> {$row['blood_group']}</p>";
    echo "<form method='POST' action='send_request.php'>";
    echo "<input type='hidden' name='email' value='" . htmlspecialchars($row['email']) . "'>";
    echo "<input type='hidden' name='name' value='" . htmlspecialchars($row['full_name']) . "'>";
    echo "<button type='submit' class='request-btn'>Request Blood</button>";
    echo "</form>";
    echo "</div>";
  }

  // Group Request Form
  echo "<form method='POST' action='send_request.php'>";
  echo "<input type='hidden' name='bulk' value='1'>";
  echo "<input type='hidden' name='all_emails' value='" . htmlspecialchars(json_encode($donors), ENT_QUOTES) . "'>";
  echo "<button type='submit' class='group-btn'>📧 Request All Donors</button>";
  echo "</form>";

} else {
  echo "<p>No matching donors found.</p>";
}
?>

</body>
</html>
