<?php
session_start();

$email = $_POST['email'] ?? '';
$inputOTP = $_POST['otp'] ?? '';

$jsonData = file_get_contents("users.json");
$data = json_decode($jsonData, true);

$userFound = false;

foreach ($data['users'] as $user) {
    if (isset($user['email']) && $user['email'] === $email) {
        $userFound = true;

        // 1. Check if OTP exists and matches
        if (isset($user['otp']) && $inputOTP == $user['otp']) {
            
            // 2. Check for expiry
            if (time() > ($user['expires_at'] ?? 0)) {
                die("OTP expired. Please login/register again.");
            }

            // 3. SUCCESS: Set final session data
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'Student'; // Pass role to session
            
            header("Location: dashboard.php");
            exit();
        } else {
            die("Invalid OTP code. <a href='javascript:history.back()'>Try again</a>");
        }
    }
}

if (!$userFound) {
    die("<h2>Hello Baby.</h2>");
}
?>