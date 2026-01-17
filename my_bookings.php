<?php require_once 'config.php'; ?>
<div class="container mt-5">
    <h5>ประวัติการจองของฉัน</h5>
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>รายการ</th>
                <th>เริ่ม</th>
                <th>ถึง</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $uid = $_SESSION['user_id'];
            $res = mysqli_query($conn, "SELECT b.*, i.item_name FROM bookings b JOIN items i ON b.item_id = i.id WHERE b.user_id = $uid ORDER BY b.id DESC");
            while($row = mysqli_fetch_assoc($res)):
            ?>
            <tr>
                <td><?= $row['item_name'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['start_date'])) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['end_date'])) ?></td>
                <td>
                    <span class="badge bg-<?php 
                        if($row['status']=='pending') echo 'warning';
                        elseif($row['status']=='approved') echo 'success';
                        else echo 'danger';
                    ?>"><?= $row['status'] ?></span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>