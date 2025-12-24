<?php
// verify-otp.php
require_once 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$email = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);
$otp = preg_replace('/[^0-9]/', '', $data['otp'] ?? '');

// Validasi input
if (empty($email) || empty($otp) || strlen($otp) !== 6) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// Baca OTP dari file
$otps = json_decode(file_get_contents(OTP_FILE), true);
$found = null;

foreach ($otps as $key => $otpData) {
    if ($otpData['email'] === $email && $otpData['otp'] === $otp) {
        $found = $otpData;
        // Hapus OTP setelah digunakan
        unset($otps[$key]);
        file_put_contents(OTP_FILE, json_encode(array_values($otps), JSON_PRETTY_PRINT));
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'message' => 'Invalid OTP']);
    exit;
}

// Cek expired
if (time() > $found['expires']) {
    echo json_encode(['success' => false, 'message' => 'OTP expired']);
    exit;
}

// SET SESSION - LOGIN BERHASIL!
$_SESSION['loggedin'] = true;
$_SESSION['email'] = $email;
$_SESSION['name'] = explode('@', $email)[0];
$_SESSION['login_time'] = time();
$_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];

// Ambil info user
$user = getUser($email);
if ($user) {
    $_SESSION['name'] = $user['name'];
    $_SESSION['join_date'] = $user['created_at'];
}

echo json_encode([
    'success' => true,
    'message' => 'Login successful',
    'user' => [
        'email' => $email,
        'name' => $_SESSION['name']
    ]
]);
?>