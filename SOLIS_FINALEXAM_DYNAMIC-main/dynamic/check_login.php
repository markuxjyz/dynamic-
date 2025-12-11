<?php

/**
 * Login Diagnostic Tool
 * This will help identify the login issue
 */

require_once 'includes/config.php';
require_once 'includes/database.php';

echo "<h2>Login Diagnostic Tool</h2>";
echo "<pre>";

// Check database connection
echo "1. Checking Database Connection...\n";
try {
    $db = new Database();
    echo "   ✓ Database connection successful\n";
    echo "   Database: " . DB_NAME . "\n";
} catch (Exception $e) {
    echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
    die();
}

// Check if users table exists
echo "\n2. Checking users table...\n";
$tables = $db->select("SHOW TABLES LIKE 'users'");
if (empty($tables)) {
    echo "   ✗ Users table does not exist!\n";
    echo "   Please run schema.sql to create the tables.\n";
} else {
    echo "   ✓ Users table exists\n";
}

// Check if admin user exists
echo "\n3. Checking admin user...\n";
$users = $db->select("SELECT * FROM users WHERE username = ?", ['admin']);
if (empty($users)) {
    echo "   ✗ Admin user does not exist!\n";
    echo "   Creating admin user now...\n";

    $password = 'password';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $username = 'admin';
        $stmt->bind_param("ss", $username, $hashedPassword);
        if ($stmt->execute()) {
            echo "   ✓ Admin user created successfully!\n";
            echo "   Username: admin\n";
            echo "   Password: password\n";
        } else {
            echo "   ✗ Error creating user: " . $stmt->error . "\n";
        }
        $stmt->close();
    }
} else {
    $user = $users[0];
    echo "   ✓ Admin user exists\n";
    echo "   User ID: " . $user['id'] . "\n";
    echo "   Username: " . $user['username'] . "\n";
    echo "   Password Hash: " . substr($user['password'], 0, 20) . "...\n";

    // Test password verification
    echo "\n4. Testing password verification...\n";
    $testPassword = 'password';
    if (password_verify($testPassword, $user['password'])) {
        echo "   ✓ Password 'password' is CORRECT\n";
    } else {
        echo "   ✗ Password 'password' is INCORRECT\n";
        echo "   Resetting password to 'password'...\n";

        $hashedPassword = password_hash($testPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE username = 'admin'";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $hashedPassword);
            if ($stmt->execute()) {
                echo "   ✓ Password reset successfully!\n";
                echo "   New password: password\n";
            } else {
                echo "   ✗ Error resetting password: " . $stmt->error . "\n";
            }
            $stmt->close();
        }
    }
}

// List all users
echo "\n5. All users in database:\n";
$allUsers = $db->select("SELECT id, username, created_at FROM users");
if (empty($allUsers)) {
    echo "   No users found\n";
} else {
    foreach ($allUsers as $u) {
        echo "   - ID: {$u['id']}, Username: {$u['username']}, Created: {$u['created_at']}\n";
    }
}

// Test login function
echo "\n6. Testing login function...\n";
require_once 'includes/auth.php';
$auth = new Auth();
if ($auth->login('admin', 'password')) {
    echo "   ✓ Login test SUCCESSFUL!\n";
    echo "   Session data:\n";
    echo "   - user_id: " . ($_SESSION['user_id'] ?? 'not set') . "\n";
    echo "   - username: " . ($_SESSION['username'] ?? 'not set') . "\n";
    echo "   - logged_in: " . ($_SESSION['logged_in'] ?? 'not set') . "\n";
} else {
    echo "   ✗ Login test FAILED!\n";
    echo "   This means there's an issue with the login function.\n";
}

echo "\n</pre>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
echo "<p><a href='reset_admin.php'>Reset Admin Password</a></p>";
