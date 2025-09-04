<?php
require_once 'auth.php';
require_admin();
require_once 'db.php';
$rows = $conn->query("SELECT * FROM repairs ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin - แจ้งซ่อม</title>
<link rel="stylesheet" href="style.css">
<script>
function approve(id){
  if(confirm('คุณต้องการอนุมัติราคาซ่อมใช่หรือไม่?')){
    fetch('repair.php?action=approve',{method:'POST',body:new URLSearchParams({id:id})})
    .then(r=>r.json()).then(res=>{alert(res.message);location.reload();});
  }
}
function updatePrice(id,input){
  fetch('repair.php?action=update',{
    method:'POST',
    body:new URLSearchParams({id:id,price_offer:input.value,status:'รออนุมัติราคาซ่อม'})
  }).then(r=>r.json()).then(res=>alert(res.message));
}
function updateStatus(id,sel){
  const status = sel.value;
  fetch('repair.php?action=update',{
    method:'POST',
    body: new URLSearchParams({id:id,status:status})
  }).then(r=>r.json()).then(res=>{
    alert(res.message);
    location.reload();
  });
}
</script>
</head>
<body>
<h1>📋 ระบบจัดการงานซ่อม</h1>
<a href="logout.php">ออกจากระบบ</a>
<table border="1" cellspacing="0" cellpadding="4">
<thead>
<tr><th>ID</th><th>ลูกค้า</th><th>โทร</th><th>อุปกรณ์</th><th>ปัญหา</th><th>วันที่แจ้ง</th><th>เวลา</th><th>วิธีส่ง</th><th>ราคาเสนอ</th><th>สถานะ</th><th>อนุมัติ</th><th>ลบ</th></tr>
</thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['customer_name']) ?></td>
<td><?= htmlspecialchars($r['phone']) ?></td>
<td><?= htmlspecialchars($r['device']) ?></td>
<td><?= htmlspecialchars($r['problem']) ?></td>
<td><?= $r['requested_date'] ?></td>
<td><?= $r['requested_time'] ?></td>
<td><?= $r['delivery_method'] ?></td>
<td><input type="number" step="0.01" value="<?= $r['price_offer'] ?>" onchange="updatePrice(<?= $r['id'] ?>,this)"></td>
<td>
<select onchange="updateStatus(<?= $r['id'] ?>, this)">
  <option value="รออนุมัติราคาซ่อม" <?= $r['status']=='รออนุมัติราคาซ่อม'?'selected':'' ?>>รออนุมัติราคาซ่อม</option>
  <option value="รอซ่อม" <?= $r['status']=='รอซ่อม'?'selected':'' ?>>รอซ่อม</option>
  <option value="กำลังซ่อม" <?= $r['status']=='กำลังซ่อม'?'selected':'' ?>>กำลังซ่อม</option>
  <option value="เสร็จสิ้น" <?= $r['status']=='เสร็จสิ้น'?'selected':'' ?>>ซ่อมเสร็จแล้ว</option>
  <option value="ยกเลิก" <?= $r['status']=='ยกเลิก'?'selected':'' ?>>ยกเลิก</option>
</select>
</td>
<td>
<?php if($r['approved']=='ยังไม่อนุมัติ' && $r['price_offer']>0): ?>
<button onclick="approve(<?= $r['id'] ?>)">อนุมัติ</button>
<?php else: ?>
<?= $r['approved'] ?>
<?php endif; ?>
</td>
<td><a href="repair.php?action=delete&id=<?= $r['id'] ?>" onclick="return confirm('ลบรายการนี้?')">ลบ</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
