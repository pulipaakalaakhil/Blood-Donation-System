<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

function sendMail($to, $name) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'pusalapatichandu7115@gmail.com';       // ✅ Replace with your Gmail
        $mail->Password   = 'kmpb bhsv vllo yujw';          // ✅ Use Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('pusalapatichandu7115@gmail.com', 'Blood Donation Team');
        $mail->addAddress($to, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Urgent Blood Donation Request';
        $mail->Body    = "Dear <strong>$name</strong>,<br><br>We urgently need your blood group for a patient in need.<br><br>Please respond if you can help.<br><br>Regards,<br><em>Blood Donation Team</em>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Mailer Error: " . $mail->ErrorInfo;
    }
}

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['bulk']) && isset($_POST['all_emails'])) {
        $donors = json_decode($_POST['all_emails'], true);
        $failures = 0;

        foreach ($donors as $donor) {
            if (!sendMail($donor['email'], $donor['full_name'])) {
                $failures++;
            }
        }
        $successMsg = ($failures === 0) ? "✅ Email sent to all donors successfully!" : "⚠ Some emails failed ($failures failed)";
    } else {
        $email = $_POST['email'] ?? '';
        $name = $_POST['name'] ?? '';
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($name)) {
            $res = sendMail($email, $name);
            $successMsg = ($res === true) ? "✅ Request sent to <strong>$name</strong>" : $res;
        } else {
            $errorMsg = "❌ Invalid email or name.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Request Result</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; text-align: center; padding: 40px; }
    .msg { padding: 20px; margin: 20px auto; border-radius: 8px; width: 500px; font-size: 18px; }
    .success { background: #d4edda; color: #155724; }
    .error { background: #f8d7da; color: #721c24; }
    a { text-decoration: none; background: #007bff; color: white; padding: 10px 20px; border-radius: 5px; }
  </style>
</head>
<body>

<h2>Blood Request Status</h2>

<?php if ($successMsg): ?>
  <div class="msg success"><?= $successMsg ?></div>
<?php endif; ?>

<?php if ($errorMsg): ?>
  <div class="msg error"><?= $errorMsg ?></div>
<?php endif; ?>

<a href="index.php">🏠 Back to Home</a>

</body>
</html>
