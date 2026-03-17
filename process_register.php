<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$jsonData = file_get_contents("users.json");
$data = json_decode($jsonData, true);

$newUser = trim($_POST['username']);
$newPassword = $_POST['password'];
$newEmail = $_POST['email'];
$confirmPassword = $_POST['confirm_password'];
// Capture role from form
$role = $_POST['role'] ?? 'Student'; 

foreach($data['users'] as $user){
    if($user['username'] === $newUser) die("Username already exists!");
}

if ($newPassword !== $confirmPassword) die("Passwords do not match!");

$otp = random_int(100000, 999999);
$expiry = time() + 300; 

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Save everything into users.json including the role
$data['users'][] = [
    'username' => $newUser,
    'email' => $newEmail,
    'password' => $hashedPassword,
    'otp' => $otp,            
    'expires_at' => $expiry,
    'role' => $role 
];
file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'llavorerandolfo6@gmail.com'; 
    $mail->Password   = 'oxpunhipiimolaju'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('llavorerandolfo6@gmail.com', 'System Admin');
    $mail->addAddress($newEmail);
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Verification Code';
    $mail->Body    = "<h3>Your OTP Code: $otp</h3><p>Valid for 5 minutes.</p>";

    $mail->send();
    header("Location: otp_verification.php?email=" . urlencode($newEmail));
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>