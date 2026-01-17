<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width: 400px;">
        <div class="card-body p-4">
            <h4 class="text-center mb-4">เข้าสู่ระบบ</h4>
            <form id="loginForm">
                <input type="email" name="email" class="form-control mb-3" placeholder="อีเมล" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="รหัสผ่าน" required>
                <button type="submit" class="btn btn-success w-100">Login</button>
            </form>
            <p class="text-center mt-3">ยังไม่มีบัญชี? <a href="register.php">สมัครที่นี่</a></p>
        </div>
    </div>
</div>
<script>
document.getElementById('loginForm').onsubmit = async (e) => {
    e.preventDefault();
    const res = await fetch('auth_db.php?action=login', { method: 'POST', body: new FormData(e.target) });
    const result = await res.json();
    if(result.status === 'success') location.href = 'index.php';
    else alert(result.message);
};
</script>
</body>
</html>