<?php
// send-otp.php
require_once 'config.php';

header('Content-Type: application/json');

// Baca input
$data = json_decode(file_get_contents('php://input'), true);
$email = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

// Generate 6-digit OTP
$otp = sprintf('%06d', rand(0, 999999));
$expires = time() + (10 * 60); // 10 minutes

// Simpan OTP ke file (simulasi database)
$otps = json_decode(file_get_contents(OTP_FILE), true);

// Hapus OTP lama untuk email ini
$otps = array_filter($otps, function($o) use ($email) {
    return $o['email'] !== $email;
});

// Tambah OTP baru
$otps[] = [
    'email' => $email,
    'otp' => $otp,
    'expires' => $expires,
    'created' => time()
];

file_put_contents(OTP_FILE, json_encode($otps, JSON_PRETTY_PRINT));

// Simpan user jika belum ada
saveUser($email);

// ======================
// KIRIM EMAIL OTP (SIMULASI)
// ======================
// Di production, pakai PHPMailer atau SendGrid
// Untuk sekarang, kita simpan di file untuk testing

$emailContent = "
================================
SUPER DASHBOARD - OTP VERIFICATION
================================

Your OTP Code: $otp
Valid until: " . date('H:i', $expires) . "

Enter this code on the login page to access your dashboard.

If you didn't request this, please ignore this email.

© 2024 SuperDashboard
";

// Simpan email ke file (untuk testing)
file_put_contents("otp_email_{$email}.txt", $emailContent);

// ======================
// UNCOMMENT UNTUK KIRIM EMAIL BENERAN:
// ======================
/*
// Install PHPMailer dulu: composer require phpmailer/phpmailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@gmail.com';
    $mail->Password = 'your-app-password';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('noreply@superdashboard.com', 'SuperDashboard');
    $mail->addAddress($email);
    
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code - SuperDashboard';
    $mail->Body = "
        <h2>Your OTP Code</h2>
        <p style='font-size: 24px; font-weight: bold; color: #007bff;'>$otp</p>
        <p>Valid for 10 minutes</p>
    ";
    
    $mail->send();
} catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
}
*/

// Untuk development, tampilkan OTP di response
$showOTP = true; // Set false untuk production

echo json_encode([
    'success' => true,
    'message' => 'OTP sent successfully',
    'otp' => $showOTP ? $otp : null, // Hapus di production!
    'email' => $email
]);
?>