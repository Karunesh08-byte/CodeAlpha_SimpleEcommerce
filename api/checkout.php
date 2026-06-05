<?php
$data = json_decode(file_get_contents('php://input'), true);
$file = '../orders.json';

if (!file_exists($file)) { file_put_contents($file, json_encode([])); }

$orders = json_decode(file_get_contents($file), true);

$newOrder = [
    "order_id" => "FLIP" . time(),
    "customer" => $data['customer'],
    "items" => $data['cart'],
    "total_amount" => $data['total'],
    "status" => "Order Confirmed",
    "timestamp" => date('Y-m-d H:i:s')
];

$orders[] = $newOrder;

file_put_contents($file, json_encode($orders, JSON_PRETTY_PRINT));

echo json_encode(["status" => "success", "order_id" => $newOrder['order_id']]);
?>