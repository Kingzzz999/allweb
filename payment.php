<?php
// payment.php
require_once 'config.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process payment
    $amount = floatval($_POST['amount'] ?? 0);
    $to = filter_var($_POST['to_email'] ?? '', FILTER_SANITIZE_EMAIL);
    $note = htmlspecialchars($_POST['note'] ?? '');
    
    if ($amount > 0 && filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $success = true;
        $message = "Payment of $amount to $to processed successfully!";
    } else {
        $success = false;
        $message = "Invalid payment details";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - SuperDashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <header class="top-bar">
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <div class="top-bar-actions">
                <span>Balance: <strong>$12,450</strong></span>
            </div>
        </header>
        
        <section class="payment-section">
            <h1><i class="fas fa-credit-card"></i> Make a Payment</h1>
            
            <?php if (isset($message)): ?>
            <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <div class="payment-container">
                <!-- Payment Form -->
                <div class="payment-form">
                    <form method="POST">
                        <div class="form-group">
                            <label for="to_email">
                                <i class="fas fa-user"></i> Recipient Email
                            </label>
                            <input 
                                type="email" 
                                id="to_email" 
                                name="to_email" 
                                placeholder="recipient@example.com" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="amount">
                                <i class="fas fa-money-bill-wave"></i> Amount ($)
                            </label>
                            <input 
                                type="number" 
                                id="amount" 
                                name="amount" 
                                placeholder="0.00" 
                                min="1" 
                                max="10000" 
                                step="0.01" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="note">
                                <i class="fas fa-sticky-note"></i> Note (Optional)
                            </label>
                            <textarea 
                                id="note" 
                                name="note" 
                                rows="3" 
                                placeholder="What's this payment for?"
                            ></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="payment_method">
                                <i class="fas fa-credit-card"></i> Payment Method
                            </label>
                            <select id="payment_method" name="payment_method">
                                <option value="card">Credit/Debit Card</option>
                                <option value="bank">Bank Transfer</option>
                                <option value="paypal">PayPal</option>
                                <option value="crypto">Cryptocurrency</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn-pay">
                            <i class="fas fa-paper-plane"></i> Send Payment
                        </button>
                    </form>
                </div>
                
                <!-- Payment Preview -->
                <div class="payment-preview">
                    <h3><i class="fas fa-receipt"></i> Payment Summary</h3>
                    <div class="preview-card">
                        <div class="preview-item">
                            <span>Recipient:</span>
                            <strong id="preview-email">-</strong>
                        </div>
                        <div class="preview-item">
                            <span>Amount:</span>
                            <strong id="preview-amount">$0.00</strong>
                        </div>
                        <div class="preview-item">
                            <span>Fee:</span>
                            <strong id="preview-fee">$0.00</strong>
                        </div>
                        <div class="preview-item total">
                            <span>Total:</span>
                            <strong id="preview-total">$0.00</strong>
                        </div>
                    </div>
                    
                    <div class="quick-payments">
                        <h4>Quick Payments</h4>
                        <div class="quick-buttons">
                            <button class="btn-quick" data-amount="10">$10</button>
                            <button class="btn-quick" data-amount="50">$50</button>
                            <button class="btn-quick" data-amount="100">$100</button>
                            <button class="btn-quick" data-amount="500">$500</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Payments -->
            <div class="recent-payments">
                <h3><i class="fas fa-history"></i> Recent Payments</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>To</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Today, 14:30</td>
                            <td>john@doe.com</td>
                            <td>$250.00</td>
                            <td><span class="status completed">Completed</span></td>
                        </tr>
                        <tr>
                            <td>Yesterday, 09:15</td>
                            <td>jane@smith.com</td>
                            <td>$120.50</td>
                            <td><span class="status completed">Completed</span></td>
                        </tr>
                        <tr>
                            <td>Nov 28, 2024</td>
                            <td>netflix@billing.com</td>
                            <td>$15.99</td>
                            <td><span class="status pending">Pending</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    
    <script>
    // Live preview
    const emailInput = document.getElementById('to_email');
    const amountInput = document.getElementById('amount');
    
    function updatePreview() {
        const amount = parseFloat(amountInput.value) || 0;
        const fee = amount * 0.029 + 0.30; // 2.9% + $0.30
        const total = amount + fee;
        
        document.getElementById('preview-email').textContent = 
            emailInput.value || '-';
        document.getElementById('preview-amount').textContent = 
            '$' + amount.toFixed(2);
        document.getElementById('preview-fee').textContent = 
            '$' + fee.toFixed(2);
        document.getElementById('preview-total').textContent = 
            '$' + total.toFixed(2);
    }
    
    emailInput.addEventListener('input', updatePreview);
    amountInput.addEventListener('input', updatePreview);
    
    // Quick payment buttons
    document.querySelectorAll('.btn-quick').forEach(button => {
        button.addEventListener('click', function() {
            amountInput.value = this.getAttribute('data-amount');
            updatePreview();
        });
    });
    
    // Initialize preview
    updatePreview();
    </script>
</body>
</html>