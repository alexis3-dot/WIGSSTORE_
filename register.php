<?php
require_once 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Securely hash the password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT * FROM `user` WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $message = "This email is already registered!";
            } else {
                // Insert matching your database columns exactly
                $stmt = $pdo->prepare("INSERT INTO `user` (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password, $phone, $address]);
                $message = "Registration successful! <a href='login.php'>Click here to login</a>";
            }
        } catch (\PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wigs Store - Register</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fcf8f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .auth-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        h2 { margin-top: 0; color: #1a1a1a; text-align: center; }
        label { font-weight: bold; font-size: 14px; color: #555; }
        input[type="text"], input[type="email"], input[type="password"], textarea { width: 100%; padding: 10px; margin: 6px 0 16px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        textarea { resize: vertical; height: 60px; }
        .btn-auth { background: #d4af37; color: white; width: 100%; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px; transition: background 0.3s; }
        .btn-auth:hover { background: #bfa030; }
        .msg { margin-bottom: 15px; color: #e74c3c; font-size: 14px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Create Account</h2>
    <?php if(!empty($message)): ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Full Name *</label>
        <input type="text" name="name" required>
        
        <label>Email Address *</label>
        <input type="email" name="email" required>
        
        <label>Password *</label>
        <input type="password" name="password" required>
        
        <label>Phone Number</label>
        <input type="text" name="phone">
        
        <label>Delivery Address</label>
        <textarea name="address"></textarea>
        
        <button type="submit" class="btn-auth">Register Profile</button>
    </form>
    <p style="margin-top:20px; font-size:14px; text-align:center;">Already have an account? <a href="login.php" style="color:#d4af37; font-weight:bold;">Login here</a></p>
</div>

</body>
</html>