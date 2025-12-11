<?php

/**
 * Admin Password Reset Utility
 * Run this file once to create/reset the admin user
 * DELETE THIS FILE after use for security
 */

require_once 'includes/config.php';
require_once 'includes/database.php';

$db = new Database();
$message = '';
$success = false;

// Default credentials
$username = 'admin';
$password = 'password'; // Change this to your desired password

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? 'admin';
    $password = $_POST['password'] ?? 'password';

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if user exists
    $existing = $db->select("SELECT id FROM users WHERE username = ?", [$username]);

    if (!empty($existing)) {
        // Update existing user
        $sql = "UPDATE users SET password = ? WHERE username = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $hashedPassword, $username);
            if ($stmt->execute()) {
                $message = "Admin password updated successfully!";
                $success = true;
            } else {
                $message = "Error updating password: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        // Insert new user
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $username, $hashedPassword);
            if ($stmt->execute()) {
                $message = "Admin user created successfully!";
                $success = true;
            } else {
                $message = "Error creating user: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Get current user info
$currentUser = $db->select("SELECT username, created_at FROM users WHERE username = ?", [$username]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <h1><i class="fas fa-key"></i> Reset Admin Password</h1>

            <?php if ($message): ?>
                <div class="<?php echo $success ? 'success-message' : 'error-message'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($currentUser)): ?>
                <div class="info-message" style="background: #dbeafe; color: #1e40af; padding: 12px; border-radius: 8px; margin-bottom: 1.5rem;">
                    <strong>Current Admin User:</strong><br>
                    Username: <?php echo htmlspecialchars($currentUser[0]['username']); ?><br>
                    Created: <?php echo date('Y-m-d H:i:s', strtotime($currentUser[0]['created_at'])); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-key"></i> New Password</label>
                    <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>" required>
                    <small>Default: password</small>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Reset Password
                </button>
            </form>

            <div class="login-footer">
                <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
            </div>

            <div style="margin-top: 2rem; padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 8px; font-size: 0.875rem;">
                <strong>⚠️ Security Warning:</strong> Delete this file (reset_admin.php) after resetting your password!
            </div>
        </div>
    </div>
</body>

</html>