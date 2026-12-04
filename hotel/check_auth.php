<?php
require '../config.php';

header('Content-Type: application/json');

if (isLoggedIn()) {
    echo json_encode([
        'authenticated' => true,
        'username' => $_SESSION['username']
    ]);
} else {
    echo json_encode(['authenticated' => false]);
}
?>
