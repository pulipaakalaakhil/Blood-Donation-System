<?php
session_start();
include 'db.php';

if (isset($_FILES['proof_file']) && isset($_SESSION['user_data'])) {
    $user = $_SESSION['user_data'];

    // Upload file
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    $file_name = time() . "_" . basename($_FILES["proof_file"]["name"]);
    $target_file = $target_dir . $file_name;

    if (!move_uploaded_file($_FILES["proof_file"]["tmp_name"], $target_file)) {
        echo "<script>alert('File upload failed.'); window.history.back();</script>";
        exit;
    }

    // Run OCR
    $ocr_output = shell_exec("python ocr.py " . escapeshellarg($target_file));
    $ocr_text = strtoupper(trim($ocr_output));

    // Extract Name (first 2 words)
    preg_match("/NAME\s*[:\-]?\s*([A-Z\s]{5,50})/i", $ocr_text, $nameLineMatch);
    $ocr_name_raw = isset($nameLineMatch[1]) ? trim($nameLineMatch[1]) : "";
    $ocr_name_words = explode(" ", $ocr_name_raw);
    $ocr_name = strtoupper(implode(" ", array_slice($ocr_name_words, 0, 2)));

    // Extract Blood Group
    preg_match("/BLOOD GROUP\s*[:\-]?\s*([ABO]{1,2}[+-])/i", $ocr_text, $bloodMatchLine);
    $ocr_blood = isset($bloodMatchLine[1]) ? strtoupper(trim($bloodMatchLine[1])) : "";

    // Extract Date of Birth → Age
    preg_match("/DATE OF BIRTH\s*[:\-]?\s*(\d{2}-\d{2}-\d{4})/i", $ocr_text, $dobMatch);
    $ocr_age = "";
    if (!empty($dobMatch[1])) {
        $dob = DateTime::createFromFormat('d-m-Y', $dobMatch[1]);
        if ($dob) {
            $today = new DateTime();
            $ocr_age = $today->diff($dob)->y;
        }
    }

    // Extract Pincode
    $ocr_pincode = "";
    if (preg_match("/PINCODE\s*[:\-]?\s*(\d{6})/i", $ocr_text, $pinMatch)) {
        $ocr_pincode = trim($pinMatch[1]);
    } elseif (preg_match("/\b\d{6}\b/", $ocr_text, $fallbackPin)) {
        $ocr_pincode = trim($fallbackPin[0]);
    }

    // Match Checks
    $nameMatch = strpos($ocr_name, strtoupper($user['full_name'])) !== false;
    $bloodMatch = ($ocr_blood === strtoupper($user['blood_group']));
    $ageMatch = ($ocr_age == $user['age']);
    $pinMatch = ($ocr_pincode == $user['pincode']);

    $reasons = [];
    if (!$nameMatch) $reasons[] = "Name mismatch";
    if (!$ageMatch)  $reasons[] = "Age mismatch";
    if (!$bloodMatch) $reasons[] = "Blood group mismatch";
    if (!$pinMatch)  $reasons[] = "Pincode mismatch";

    // Output Table
    echo "<!DOCTYPE html><html><head><title>Verification</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 30px; text-align: center; }
        table { margin: auto; width: 80%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background-color: #d9534f; color: white; }
        tr.mismatch td { background-color: #f8d7da; }
        .btn { padding: 10px 20px; margin: 15px; background-color: #d9534f; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background-color: #c9302c; }
        .success { color: green; }
        .error { color: red; font-weight: bold; }
    </style></head><body>";

    echo "<h2>📃 Proof Verification Table</h2>";
    echo "<table>
        <tr><th>Field</th><th>User Entry</th><th>Extracted from Proof</th></tr>";

    echo "<tr class='" . (!$nameMatch ? "mismatch" : "") . "'>
        <td>Name</td><td>" . htmlspecialchars($user['full_name']) . "</td><td>" . htmlspecialchars($ocr_name) . "</td></tr>";

    echo "<tr class='" . (!$ageMatch ? "mismatch" : "") . "'>
        <td>Age</td><td>{$user['age']}</td><td>" . ($ocr_age ?: "Not Found") . "</td></tr>";

    echo "<tr class='" . (!$bloodMatch ? "mismatch" : "") . "'>
        <td>Blood Group</td><td>{$user['blood_group']}</td><td>$ocr_blood</td></tr>";

    echo "<tr class='" . (!$pinMatch ? "mismatch" : "") . "'>
        <td>Pincode</td><td>{$user['pincode']}</td><td>" . ($ocr_pincode ?: "Not Found") . "</td></tr>";

    echo "</table><br>";

    // ✅ If all match → insert into DB
    if (empty($reasons)) {
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $user['email']);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "<p class='error'>Email already registered.</p>";
            echo "<form action='register.php'><button class='btn'>Back to Registration</button></form>";
        } else {
            // ✅ Hash password before insert
            $hashed_password = password_hash($user['password'], PASSWORD_BCRYPT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, age, email, password, gender, blood_group, phone_number, city, pincode)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissssssi", 
                $user['full_name'], $user['age'], $user['email'], $hashed_password,
                $user['gender'], $user['blood_group'], $user['phone_number'], $user['city'], $user['pincode']
            );

            if ($stmt->execute()) {
                echo "<p class='success'>✅ Registration Successful!</p>";
                echo "<form action='index.php'><button class='btn'>Go to Home</button></form>";
            } else {
                echo "<p class='error'>❌ Database Error.</p>";
                echo "<form action='register.php'><button class='btn'>Back to Registration</button></form>";
            }
        }
    } else {
        echo "<p class='error'>❌ Registration Failed</p><ul>";
        foreach ($reasons as $r) echo "<li>$r</li>";
        echo "</ul>";
        echo "<form action='register.php'><button class='btn'>Back to Registration</button></form>";
    }

    echo "</body></html>";
    unset($_SESSION['user_data']);
    $conn->close();

} else {
    echo "<script>alert('Invalid request.'); window.location.href='index.php';</script>";
}
?>
