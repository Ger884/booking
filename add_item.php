<?php 
require_once 'config.php'; 
// ป้องกันการเข้าถึงหากไม่ได้ Login
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มรายการใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle"></i> เพิ่มอุปกรณ์ / สถานที่ใหม่</h5>
        </div>
        <div class="card-body p-4">
            <form id="addForm">
                <input type="hidden" name="action" value="create">

                <div class="mb-3">
                    <label class="form-label">ชื่ออุปกรณ์หรือสถานที่</label>
                    <input type="text" name="item_name" class="form-control" placeholder="เช่น โปรเจคเตอร์, ห้องประชุม A" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ประเภทรายการ</label>
                    <select name="item_type" class="form-select" required>
                        <option value="" selected disabled>-- เลือกประเภท --</option>
                        <option value="อุปกรณ์">อุปกรณ์</option>
                        <option value="สถานที่">สถานที่</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">สถานะเริ่มต้น</label>
                    <select name="status" class="form-select">
                        <option value="available" selected>ว่าง (พร้อมใช้งาน)</option>
                        <option value="busy">ไม่ว่าง (ปิดปรับปรุง/กำลังใช้งาน)</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">บันทึกข้อมูล</button>
                    <a href="index.php" class="btn btn-outline-secondary w-100">ยกเลิก</a>
                </div>
            </form>
            <div id="msg" class="mt-3"></div>
        </div>
    </div>
</div>

<script>
document.getElementById('addForm').onsubmit = async (e) => {
    e.preventDefault();
    const msg = document.getElementById('msg');
    msg.innerHTML = '<div class="alert alert-info py-2">กำลังบันทึก...</div>';

    try {
        const res = await fetch('action_db.php', {
            method: 'POST',
            body: new FormData(e.target)
        });
        const result = await res.json();

        if (result.status === 'success') {
            msg.innerHTML = `<div class="alert alert-success py-2">เพิ่มข้อมูลสำเร็จ! ระบบกำลังพากลับหน้าหลัก...</div>`;
            setTimeout(() => location.href = 'index.php', 1500);
        } else {
            msg.innerHTML = `<div class="alert alert-danger py-2">${result.message || 'เกิดข้อผิดพลาด'}</div>`;
        }
    } catch (error) {
        msg.innerHTML = '<div class="alert alert-danger py-2">เกิดข้อผิดพลาดในการเชื่อมต่อ</div>';
    }
};
</script>
</body>
</html>