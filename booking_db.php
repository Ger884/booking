<?php
// 1. ปิดการแสดงผล Error ออกทางหน้าจอ (เพราะจะทำให้ JSON พัง)
ini_set('display_errors', 0); 
header('Content-Type: application/json');

require_once 'config.php';

// 2. ตรวจสอบ Session
if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Session หมดอายุ กรุณา Login ใหม่']);
    exit;
}

try {
    $user_id = $_SESSION['id'];
    $item_id = $_POST['item_id'] ?? null;
    $start = $_POST['start_date'] ?? null;
    $end = $_POST['end_date'] ?? null;

    if (!$item_id || !$start || !$end) {
        throw new Exception("กรุณากรอกข้อมูลให้ครบถ้วน");
    }

    // 3. บันทึกข้อมูล
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, item_id, start_date, end_date, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("iiss", $user_id, $item_id, $start, $end);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'จองสำเร็จ!']);
    } else {
        throw new Exception("บันทึกข้อมูลไม่สำเร็จ: " . $conn->error);
    }

} catch (Exception $e) {
    // ส่ง Error กลับไปในรูปแบบ JSON เท่านั้น
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>