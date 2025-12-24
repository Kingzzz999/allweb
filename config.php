<?php
// config.php
session_start();
date_default_timezone_set('Asia/Jakarta');

// Database simulation (pakai file JSON, nanti bisa ganti MySQL)
define('USERS_FILE', 'users.json');
define('OTP_FILE', 'otp.json');

// Initialize files jika belum ada
if (!file_exists(USERS_FILE)) {
    file_put_contents(USERS_FILE, json_encode([]));
}
if (!file_exists(OTP_FILE)) {
    file_put_contents(OTP_FILE, json_encode([]));
}

// Simpan user (simulasi database)
function saveUser($email, $name = null) {
    $users = json_decode(file_get_contents(USERS_FILE), true);
    
    // Cek jika user sudah ada
    foreach($users as $user) {
        if($user['email'] === $email) {
            return true;
        }
    }
    
    // Tambah user baru
    $users[] = [
        'email' => $email,
        'name' => $name ?: explode('@', $email)[0],
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
}

// Ambil user by email
function getUser($email) {
    $users = json_decode(file_get_contents(USERS_FILE), true);
    foreach($users as $user) {
        if($user['email'] === $email) {
            return $user;
        }
    }
    return null;
}

// Fungsi redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Check jika sudah login
function checkLogin() {
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        redirect('index.php');
    }
}
?>