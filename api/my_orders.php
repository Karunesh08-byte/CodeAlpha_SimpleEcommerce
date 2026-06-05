<?php
$file = './../orders.json';


if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

$orders = json_decode(file_get_contents($file), true);


$latest_orders = array_reverse($orders);

echo json_encode($latest_orders);
?>