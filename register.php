<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width: 500px;">
        <div class="card-body p-4">
            <h4 class="text-center mb-4">สมัครสมาชิก</h4>
            <form id="regForm">
                <input type="text" name="fullname" class="form-control mb-3" placeholder="ชื่อ-นามสกุล" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="อีเมล" required>
                <div class="row">
                    <div class="col-6 mb-3">
                        <input type="date" id="birthday" name="birthday" class="form-control" onchange="calAge()" required>
                    </div>
                    <div class="col-6 mb-3">
                        <input type="text" id="age" name="age" class="form-control" placeholder="อายุ" readonly>
                    </div>
                </div>
                <input type="password" name="password" class="form-control mb-3" placeholder="รหัสผ่าน" required>
                <div id="msg"></div>
                <button type="submit" class="btn btn-primary w-100">ลงทะเบียน</button>
            </form>
            <p class="text-center mt-3">มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
        </div>
    </div>
</div>
<script>
function calAge() {
    const birth = new Date(document.getElementById('birthday').value);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
    document.getElementById('age').value = age;
}

document.getElementById('regForm').onsubmit = async (e) => {
    e.preventDefault();
    const res = await fetch('auth_db.php?action=register', { method: 'POST', body: new FormData(e.target) });
    const result = await res.json();
    alert(result.message);
    if(result.status === 'success') location.href = 'login.php';
};
</script>
</body>
</html>