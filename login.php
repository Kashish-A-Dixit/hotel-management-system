<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        jsonResponse(false, 'Security validation failed. Please try again.');
    }

    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        jsonResponse(false, 'Username and password are required.');
    }

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT Admin_id, Password FROM admin WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        // Verify password with bcrypt
        if (password_verify($password, $admin['Password'])) {
            $_SESSION['admin_id'] = $admin['Admin_id'];
            $_SESSION['username'] = $username;
            jsonResponse(true, 'Login successful', ['redirect' => 'hotel/dashboard.html']);
        } else {
            jsonResponse(false, 'Invalid username or password.');
        }
    } else {
        jsonResponse(false, 'Invalid username or password.');
    }
    
    $stmt->close();
}
?>
