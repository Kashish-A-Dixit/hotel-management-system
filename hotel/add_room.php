<?php
require '../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        jsonResponse(false, 'Security validation failed. Please try again.');
    }

    $room_number = sanitize($_POST['room_number'] ?? '');
    $room_type = sanitize($_POST['room_type'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $status = sanitize($_POST['status'] ?? 'Available');
    $hotel_id = intval($_POST['hotel_id'] ?? 1);

    // Validation
    if (empty($room_number) || empty($room_type) || $price <= 0) {
        jsonResponse(false, 'Room number, type, and price are required. Price must be greater than 0.');
    }

    if ($price < 1000) {
        jsonResponse(false, 'Minimum room price is ₹1000.');
    }

    // Check if room already exists
    $check_stmt = $conn->prepare("SELECT Room_id FROM rooms WHERE Hotel_id = ? AND Room_type LIKE ?");
    $room_check = "%" . $room_number . "%";
    $check_stmt->bind_param("is", $hotel_id, $room_check);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        jsonResponse(false, 'Room already exists in this hotel.');
    }
    $check_stmt->close();

    // Insert room
    $stmt = $conn->prepare("INSERT INTO rooms (Hotel_id, Room_type, Room_price, Status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $hotel_id, $room_type, $price, $status);

    if ($stmt->execute()) {
        jsonResponse(true, 'Room added successfully.', ['room_id' => $stmt->insert_id]);
    } else {
        jsonResponse(false, 'Error adding room: ' . $conn->error);
    }

    $stmt->close();
}
?>
