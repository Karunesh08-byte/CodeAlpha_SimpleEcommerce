<?php
header('Content-Type: application/json');
$file = '../users.json';
$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

if ($action == 'register') {
    $users = json_decode(file_get_contents($file), true) ?: [];
    
    foreach($users as $u) {
        if($u['user'] == $input['user']) {
            echo json_encode(['message' => 'Username already exists!']);
            exit;
        }
    }
    
    $users[] = ['user' => $input['user'], 'pass' => password_hash($input['pass'], PASSWORD_DEFAULT)];
    file_put_contents($file, json_encode($users));
    echo json_encode(['message' => 'Registered successfully!']);

} elseif ($action == 'login') { 
    $users = json_decode(file_get_contents($file), true) ?: [];
    $found = false;
    
    foreach ($users as $u) {
        if ($u['user'] == $input['user'] && password_verify($input['pass'], $u['pass'])) {
            $found = true;
            break;
        }
    }
    echo json_encode(['success' => $found]);
}
?>