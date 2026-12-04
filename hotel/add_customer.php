<?php
require '../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        jsonResponse(false, 'Security validation failed. Please try again.');
    }

    $customer_name = sanitize($_POST['customer_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $marital_status = sanitize($_POST['marital_status'] ?? '');

    // Validation
    if (empty($customer_name) || empty($phone) || empty($email)) {
        jsonResponse(false, 'Customer name, phone, and email are required.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonResponse(false, 'Invalid email format.');
    }

    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        jsonResponse(false, 'Phone number must be 10 digits.');
    }

    // Insert customer
    $stmt = $conn->prepare("INSERT INTO customer (Customer_name, Phone_no, Email, Address, Marital_Status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $customer_name, $phone, $email, $address, $marital_status);

    if ($stmt->execute()) {
        jsonResponse(true, 'Customer added successfully.', ['customer_id' => $stmt->insert_id]);
    } else {
        jsonResponse(false, 'Error adding customer: ' . $conn->error);
    }

    $stmt->close();
}
?>
