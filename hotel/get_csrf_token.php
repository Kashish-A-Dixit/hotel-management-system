<?php
require '../config.php';

header('Content-Type: application/json');
echo json_encode(['csrf_token' => generateCSRFToken()]);
?>
