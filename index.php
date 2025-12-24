<?php
// index.php
require_once 'config.php';

// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Super Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo & Title -->
            <div class="logo">
                <i class="fas fa-rocket"></i>
                <h1>SuperDashboard</h1>
                <p class="subtitle">One hub to rule them all</p>
            </div>
            
            <!-- Login Form -->
            <form id="loginForm" class="login-form">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        placeholder="yourname@gmail.com" 
                        required
                    >
                </div>
                
                <div class="form-group" id="otpSection" style="display: none;">
                    <label for="otp">
                        <i class="fas fa-shield-alt"></i> OTP Code
                    </label>
                    <div class="otp-input-group">
                        <input 
                            type="text" 
                            id="otp" 
                            placeholder="6-digit code" 
                            maxlength="6"
                            pattern="\d{6}"
                        >
                        <button type="button" class="btn-resend" id="resendBtn">
                            Resend OTP
                        </button>
                    </div>
                    <small class="otp-hint">
                        Check your email for OTP code (valid for 10 minutes)
                    </small>
                </div>
                
                <button type="submit" class="btn-login" id="submitBtn">
                    <i class="fas fa-paper-plane"></i> Send OTP
                </button>
                
                <div class="divider">
                    <span>or login with</span>
                </div>
                
                <button type="button" class="btn-google">
                    <i class="fab fa-google"></i> Sign in with Google
                </button>
            </form>
            
            <div class="features">
                <h3><i class="fas fa-star"></i> What's Inside?</h3>
                <ul>
                    <li><i class="fas fa-credit-card"></i> Payment System</li>
                    <li><i class="fas fa-user-friends"></i> Social Media Dashboard</li>
                    <li><i class="fas fa-chart-line"></i> Analytics</li>
                    <li><i class="fas fa-cog"></i> Settings & Profile</li>
                </ul>
            </div>
            
            <div class="footer">
                <p>New here? Just enter your email!</p>
                <p class="copyright">© 2024 SuperDashboard • Made with ❤️</p>
            </div>
        </div>
        
        <!-- Notification Toast -->
        <div id="toast" class="toast"></div>
    </div>
    
    <script>
    // DOM Elements
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const otpSection = document.getElementById('otpSection');
    const otpInput = document.getElementById('otp');
    const submitBtn = document.getElementById('submitBtn');
    const resendBtn = document.getElementById('resendBtn');
    const toast = document.getElementById('toast');
    
    let isOTPSent = false;
    let userEmail = '';
    
    // Show notification
    function showToast(message, type = 'success') {
        toast.textContent = message;
        toast.className = `toast ${type}`;
        toast.style.display = 'block';
        
        setTimeout(() => {
            toast.style.display = 'none';
        }, 3000);
    }
    
    // Send OTP request
    async function sendOTP(email) {
        try {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            const response = await fetch('send-otp.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email: email })
            });
            
            const result = await response.json();
            
            if (result.success) {
                showToast('OTP sent to your email!', 'success');
                otpSection.style.display = 'block';
                submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Verify OTP';
                submitBtn.disabled = false;
                isOTPSent = true;
                userEmail = email;
                
                // Start resend timer
                startResendTimer();
            } else {
                showToast(result.message || 'Error sending OTP', 'error');
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP';
                submitBtn.disabled = false;
            }
        } catch (error) {
            showToast('Network error. Please try again.', 'error');
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send OTP';
            submitBtn.disabled = false;
        }
    }
    
    // Verify OTP
    async function verifyOTP(email, otp) {
        try {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
            
            const response = await fetch('verify-otp.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email: email, otp: otp })
            });
            
            const result = await response.json();
            
            if (result.success) {
                showToast('Login successful! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1500);
            } else {
                showToast(result.message || 'Invalid OTP', 'error');
                submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Verify OTP';
                submitBtn.disabled = false;
            }
        } catch (error) {
            showToast('Verification failed', 'error');
            submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Verify OTP';
            submitBtn.disabled = false;
        }
    }
    
    // Resend OTP timer
    function startResendTimer() {
        let timeLeft = 60;
        resendBtn.disabled = true;
        
        const timer = setInterval(() => {
            resendBtn.innerHTML = `Resend (${timeLeft}s)`;
            timeLeft--;
            
            if (timeLeft < 0) {
                clearInterval(timer);
                resendBtn.innerHTML = 'Resend OTP';
                resendBtn.disabled = false;
            }
        }, 1000);
    }
    
    // Form submission
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = emailInput.value.trim();
        
        if (!isValidEmail(email)) {
            showToast('Please enter a valid email address', 'error');
            return;
        }
        
        if (!isOTPSent) {
            sendOTP(email);
        } else {
            const otp = otpInput.value.trim();
            if (otp.length !== 6 || !/^\d+$/.test(otp)) {
                showToast('Please enter a valid 6-digit OTP', 'error');
                return;
            }
            verifyOTP(userEmail, otp);
        }
    });
    
    // Resend OTP
    resendBtn.addEventListener('click', function() {
        if (userEmail && !resendBtn.disabled) {
            sendOTP(userEmail);
        }
    });
    
    // Google Sign-in button
    document.querySelector('.btn-google').addEventListener('click', function() {
        showToast('Google sign-in coming soon!', 'info');
    });
    
    // Email validation
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
    
    // Auto focus OTP after typing
    otpInput.addEventListener('input', function() {
        if (this.value.length === 6) {
            verifyOTP(userEmail, this.value);
        }
    });
    </script>
</body>
</html>