<?php
require '../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        jsonResponse(false, 'Security validation failed. Please try again.');
    }

    $customer_id = intval($_POST['customer_id'] ?? 0);
    $room_id = intval($_POST['room_id'] ?? 0);
    $check_in = sanitize($_POST['check_in_date'] ?? '');
    $check_out = sanitize($_POST['check_out_date'] ?? '');

    // Validation
    if ($customer_id <= 0 || $room_id <= 0) {
        jsonResponse(false, 'Please select a valid customer and room.');
    }

    if (empty($check_in) || empty($check_out)) {
        jsonResponse(false, 'Check-in and check-out dates are required.');
    }

    // Validate dates
    $check_in_dt = DateTime::createFromFormat('Y-m-d', $check_in);
    $check_out_dt = DateTime::createFromFormat('Y-m-d', $check_out);
    
    if (!$check_in_dt || !$check_out_dt || $check_in_dt >= $check_out_dt) {
        jsonResponse(false, 'Check-out date must be after check-in date.');
    }

    if ($check_in_dt <= new DateTime()) {
        jsonResponse(false, 'Check-in date must be in the future.');
    }

    // Check if room is available
    $availability = $conn->prepare("SELECT Status FROM rooms WHERE Room_id = ?");
    $availability->bind_param("i", $room_id);
    $availability->execute();
    $result = $availability->get_result();
    
    if ($result->num_rows === 0) {
        jsonResponse(false, 'Room not found.');
    }
    
    $room = $result->fetch_assoc();
    if ($room['Status'] !== 'Available') {
        jsonResponse(false, 'Selected room is not available.');
    }
    $availability->close();

    // Insert booking
    $booking_date = date('Y-m-d');
    $booking_status = 'Pending';
    
    $stmt = $conn->prepare("INSERT INTO booking (Customer_id, Room_id, Booking_date, Check_In_Date, Check_Out_Date, Booking_status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $customer_id, $room_id, $booking_date, $check_in, $check_out, $booking_status);

    if ($stmt->execute()) {
        jsonResponse(true, 'Booking created successfully.', ['booking_id' => $stmt->insert_id]);
    } else {
        jsonResponse(false, 'Error creating booking: ' . $conn->error);
    }

    $stmt->close();
}
?>
