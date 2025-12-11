<?php

/**
 * Quick Admin Fix - Creates/Updates admin user with password 'password'
 * Run this once, then DELETE this file
 */

require_once 'includes/config.php';
require_once 'includes/database.php';

$db = new Database();
$username = 'admin';
$password = 'password';

// Generate fresh password hash
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Fixing Admin Login...</h2>";
echo "<pre>";

// Check if user exists
$existing = $db->select("SELECT id FROM users WHERE username = ?", [$username]);

if (!empty($existing)) {
    // Update existing user
    echo "Updating existing admin user...\n";
    $sql = "UPDATE users SET password = ? WHERE username = ?";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $hashedPassword, $username);
        if ($stmt->execute()) {
            echo "✓ Admin password updated successfully!\n\n";
            echo "Login Credentials:\n";
            echo "Username: admin\n";
            echo "Password: password\n\n";
        } else {
            echo "✗ Error: " . $stmt->error . "\n";
        }
        $stmt->close();
    }
} else {
    // Create new user
    echo "Creating new admin user...\n";
    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $username, $hashedPassword);
        if ($stmt->execute()) {
            echo "✓ Admin user created successfully!\n\n";
            echo "Login Credentials:\n";
            echo "Username: admin\n";
            echo "Password: password\n\n";
        } else {
            echo "✗ Error: " . $stmt->error . "\n";
        }
        $stmt->close();
    }
}

// Verify the password works
echo "Verifying password...\n";
$users = $db->select("SELECT * FROM users WHERE username = ?", [$username]);
if (!empty($users)) {
    $user = $users[0];
    if (password_verify($password, $user['password'])) {
        echo "✓ Password verification successful!\n";
    } else {
        echo "✗ Password verification failed!\n";
    }
}

echo "\n</pre>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Try logging in with username: <strong>admin</strong> and password: <strong>password</strong></li>";
echo "<li><strong style='color: red;'>DELETE this file (fix_admin.php) for security!</strong></li>";
echo "</ol>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
