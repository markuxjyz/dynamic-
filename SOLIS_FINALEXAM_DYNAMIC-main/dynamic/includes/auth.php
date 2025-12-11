<?php
require_once 'database.php';

class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function login($username, $password)
    {
        if (empty($username) || empty($password)) {
            return false;
        }

        $sql = "SELECT * FROM users WHERE username = ?";
        $result = $this->db->select($sql, [$username]);

        // Check if result is valid and has exactly one user
        if (is_array($result) && count($result) === 1) {
            $user = $result[0];

            // Check if password field exists
            if (!isset($user['password'])) {
                return false;
            }

            // Verify password
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;
                return true;
            }
        }
        return false;
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function logout()
    {
        session_destroy();
        header('Location: ../index.php');
        exit();
    }

    public function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            header('Location: ../login.php');
            exit();
        }
    }
}
