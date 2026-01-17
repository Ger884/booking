<?php 
require_once 'config.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">ยินดีต้อนรับคุณ <?= $_SESSION['user_name'] ?></span>
    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between">
            <h5>รายการอุปกรณ์</h5>
            <button class="btn btn-primary btn-sm" onclick="location.href='add_item.php'">+ เพิ่มของ</button>
            <button class="btn btn-primary btn-sm" onclick="location.href='booking.php'">+ จองของ</button>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ชื่อ</th>
                        <th>ประเภท</th>
                        <th>สถานะ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM items");
                    while($row = mysqli_fetch_assoc($res)):
                    ?>
                    <tr>
                        <td><?= $row['item_name'] ?></td>
                        <td><?= $row['item_type'] ?></td>
                        <td><span class="badge bg-<?= $row['status']=='available'?'success':'danger' ?>"><?= $row['status'] ?></span></td>
                        <td>
                            <a href="edit_item.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">แก้ไข</a>
                            <button class="btn btn-sm btn-danger" onclick="deleteItem(<?= $row['id'] ?>)">ลบ</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function deleteItem(id) {
    if(!confirm('ยืนยันการลบ?')) return;
    const res = await fetch(`action_db.php?action=delete&id=${id}`);
    const result = await res.json();
    if(result.status === 'success') location.reload();
}
</script>
</body>
</html>