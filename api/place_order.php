<?php
header('Content-Type: application/json');
$file = '../orders.json';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

$orders = [];
if (file_exists($file)) {
    $orders = json_decode(file_get_contents($file), true) ?: [];
}

$order_id = 'FLIP' . time() . rand(10, 99);


$new_order = [
    'order_id' => $order_id,
    'customer' => $input['customer'],
    'items' => $input['items'],
    'total_amount' => $input['total_amount'],
    'status' => 'Order Confirmed',
    'timestamp' => date('Y-m-d H:i:s')
];

$orders[] = $new_order;

if (file_put_contents($file, json_encode($orders, JSON_PRETTY_PRINT))) {
    echo json_encode(['success' => true, 'order_id' => $order_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save order in JSON']);
}
?>