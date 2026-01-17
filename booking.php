<?php 
require_once 'config.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จองอุปกรณ์/สถานที่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow mx-auto" style="max-width: 600px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">สร้างรายการจองใหม่</h5>
            </div>
            <div class="card-body">
                <form id="bookingForm">
                    <div class="mb-3">
                        <label class="form-label">เลือกรายการที่ต้องการจอง</label>
                        <select name="item_id" class="form-select" required>
                            <option value="">-- เลือกรายการ --</option>
                            <?php
                            $items = mysqli_query($conn, "SELECT * FROM items WHERE status = 'available'");
                            while($item = mysqli_fetch_assoc($items)) {
                                echo "<option value='{$item['id']}'>{$item['item_name']} ({$item['item_type']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">วันที่/เวลาเริ่ม</label>
                            <input type="datetime-local" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">วันที่/เวลาสิ้นสุด</label>
                            <input type="datetime-local" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div id="msg"></div>
                    <button type="submit" class="btn btn-success w-100 mt-3">ยืนยันการจอง</button>
                    <a href="index.php" class="btn btn-link w-100 mt-2">กลับหน้าหลัก</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('bookingForm').onsubmit = async (e) => {
    e.preventDefault();
    
    // บรรทัดนี้ช่วยเช็กว่าฟังก์ชันทำงานไหม ถ้ากดแล้วมี Alert เด้ง แสดงว่า JS ทำงาน
    console.log("กำลังส่งข้อมูล..."); 

    try {
        const formData = new FormData(e.target);
        const res = await fetch('booking_db.php', {
            method: 'POST',
            body: formData
        });

        // เช็กว่าไฟล์ PHP ส่งค่ากลับมาเป็น JSON จริงไหม
        const result = await res.json(); 
        console.log(result);

        const msg = document.getElementById('msg');
        if(result.status === 'success') {
            msg.innerHTML = `<div class="alert alert-success mt-2">${result.message}</div>`;
            setTimeout(() => location.href = 'my_bookings.php', 2000);
        } else {
            msg.innerHTML = `<div class="alert alert-danger mt-2">${result.message}</div>`;
        }
    } catch (error) {
        console.error("Error:", error);
        alert("เกิดข้อผิดพลาด: " + error.message);
    }
};
</script>
</body>
</html>