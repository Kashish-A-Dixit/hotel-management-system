<?php
require '../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        jsonResponse(false, 'Security validation failed. Please try again.');
    }

    $booking_id = intval($_POST['booking_id'] ?? 0);
    $amount = floatval($_POST['amount'] ?? 0);
    $payment_date = sanitize($_POST['payment_date'] ?? '');
    $method = sanitize($_POST['method'] ?? '');

    // Validation
    if ($booking_id <= 0 || $amount <= 0) {
        jsonResponse(false, 'Please select a valid booking and enter amount.');
    }

    if (empty($payment_date) || empty($method)) {
        jsonResponse(false, 'Payment date and method are required.');
    }

    // Validate payment date
    $payment_dt = DateTime::createFromFormat('Y-m-d', $payment_date);
    if (!$payment_dt || $payment_dt > new DateTime()) {
        jsonResponse(false, 'Payment date must be today or earlier.');
    }

    // Check if booking exists
    $booking_check = $conn->prepare("SELECT Booking_id FROM booking WHERE Booking_id = ?");
    $booking_check->bind_param("i", $booking_id);
    $booking_check->execute();
    
    if ($booking_check->get_result()->num_rows === 0) {
        jsonResponse(false, 'Booking not found.');
    }
    $booking_check->close();

    // Insert payment
    $payment_status = 'Completed';
    $stmt = $conn->prepare("INSERT INTO payment (Booking_id, Amount, Payment_date, Method, Payment_status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $booking_id, $amount, $payment_date, $method, $payment_status);

    if ($stmt->execute()) {
        jsonResponse(true, 'Payment recorded successfully.', ['payment_id' => $stmt->insert_id]);
    } else {
        jsonResponse(false, 'Error recording payment: ' . $conn->error);
    }

    $stmt->close();
}
?>
