<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['user_data'] = [
        'full_name'    => $_POST['full_name'],
        'age'          => $_POST['age'],
        'email'        => $_POST['email'],
        'password'     => $_POST['password'],
        'gender'       => $_POST['gender'],
        'blood_group'  => $_POST['blood_group'],
        'phone_number' => $_POST['phone_number'],
        'city'         => $_POST['city'],
        'pincode'      => $_POST['pincode'] // ✅ Include this line
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Upload Government Proof</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background-color: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #d9534f;
    }

    input[type="file"] {
      margin: 20px 0;
      width: 100%;
      padding: 10px;
    }

    input[type="submit"] {
      background-color: #d9534f;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    input[type="submit"]:hover {
      background-color: #c9302c;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Step 2: Upload Government Proof</h2>
    <form method="POST" action="save_user.php" enctype="multipart/form-data">
      <input type="file" name="proof_file" accept=".pdf,.jpg,.jpeg,.png" required><br>
      <input type="submit" value="Finish Registration">
    </form>
  </div>
</body>
</html>
