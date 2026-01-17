<?php
require_once 'config.php';
header('Content-Type: application/json');
$action = $_GET['action'] ?? '';

if ($action == 'register') {
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, birthday, age, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $_POST['fullname'], $_POST['email'], $_POST['birthday'], $_POST['age'], $pass);
    echo json_encode($stmt->execute() ? ['status'=>'success','message'=>'สำเร็จ'] : ['status'=>'error','message'=>'อีเมลซ้ำ']);
}

if ($action == 'login') {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $_POST['email']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error', 'message'=>'อีเมลหรือรหัสผ่านผิด']);
    }
}
?>