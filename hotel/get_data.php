<?php
require '../config.php';
requireLogin();

// Get customers for dropdown
if ($_GET['action'] === 'customers') {
    $customers = $conn->query("SELECT Customer_id, Customer_name FROM customer ORDER BY Customer_name");
    $result = [];
    while ($row = $customers->fetch_assoc()) {
        $result[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $result]);
}

// Get available rooms for dropdown
elseif ($_GET['action'] === 'rooms') {
    $rooms = $conn->query("SELECT Room_id, Room_type, Room_price FROM rooms WHERE Status = 'Available' ORDER BY Room_type");
    $result = [];
    while ($row = $rooms->fetch_assoc()) {
        $result[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $result]);
}

// Get bookings for payment
elseif ($_GET['action'] === 'bookings') {
    $bookings = $conn->query("
        SELECT 
            b.Booking_id,
            c.Customer_name,
            r.Room_price
        FROM booking b
        JOIN customer c ON b.Customer_id = c.Customer_id
        JOIN rooms r ON b.Room_id = r.Room_id
        WHERE b.Booking_status = 'Pending'
        ORDER BY b.Booking_id DESC
    ");
    $result = [];
    while ($row = $bookings->fetch_assoc()) {
        $result[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $result]);
}
?>
