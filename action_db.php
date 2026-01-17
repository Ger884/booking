<?php
require_once 'config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? ($_GET['action'] ?? '');

if ($action === 'create') {
    $name = $_POST['item_name'];
    $type = $_POST['item_type'];
    $status = $_POST['status'] ?? 'available';

    $stmt = $conn->prepare("INSERT INTO items (item_name, item_type, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $type, $status);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
    $stmt->close();
}
// ส่วนของ action อื่นๆ เช่น update, delete ให้ใส่ต่อในไฟล์เดียวกันได้เลย
?>