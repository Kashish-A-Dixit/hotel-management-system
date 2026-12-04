<?php
require '../config.php';
requireLogin();

// Fetch report data
$customers_result = $conn->query("SELECT COUNT(*) as total FROM customer");
$customers = $customers_result->fetch_assoc()['total'];

$rooms_result = $conn->query("SELECT COUNT(*) as total FROM rooms");
$rooms = $rooms_result->fetch_assoc()['total'];

$bookings_result = $conn->query("SELECT COUNT(*) as total FROM booking");
$bookings = $bookings_result->fetch_assoc()['total'];

$revenue_result = $conn->query("SELECT SUM(Amount) as total FROM payment WHERE Payment_status = 'Completed'");
$revenue = $revenue_result->fetch_assoc()['total'] ?? 0;

// Fetch booking details
$bookings_detail = $conn->query("
    SELECT 
        b.Booking_id,
        c.Customer_name,
        r.Room_type,
        r.Room_price,
        b.Check_In_Date,
        b.Check_Out_Date,
        b.Booking_status
    FROM booking b
    JOIN customer c ON b.Customer_id = c.Customer_id
    JOIN rooms r ON b.Room_id = r.Room_id
    ORDER BY b.Booking_id DESC
    LIMIT 20
");

$result = [
    'success' => true,
    'data' => [
        'total_customers' => $customers,
        'total_rooms' => $rooms,
        'total_bookings' => $bookings,
        'total_revenue' => number_format($revenue, 2),
        'bookings_detail' => []
    ]
];

while ($row = $bookings_detail->fetch_assoc()) {
    $result['data']['bookings_detail'][] = $row;
}

header('Content-Type: application/json');
echo json_encode($result);
?>
