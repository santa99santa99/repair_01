<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
$action = $_GET['action'] ?? '';

function json_out($arr){ echo json_encode($arr, JSON_UNESCAPED_UNICODE); exit; }

if($action === 'add'){
  $customer = trim($_POST['customer_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $device = trim($_POST['device'] ?? '');
  $problem = trim($_POST['problem'] ?? '');
  $date = $_POST['requested_date'] ?? '';
  $time = $_POST['requested_time'] ?? '';
  $delivery = $_POST['delivery_method'] ?? 'นำมาที่ร้าน';

  if(!$customer || !$phone || !$device || !$problem || !$date || !$time)
    json_out(['ok'=>false,'message'=>'ข้อมูลไม่ครบ']);

  $image_name = null;
  if(isset($_FILES['image']) && $_FILES['image']['error']===0){
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image_name = uniqid().'.'.$ext;
    if(!is_dir('uploads')) mkdir('uploads',0777,true);
    move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'.$image_name);
  }

  $stmt = $conn->prepare("INSERT INTO repairs(customer_name, phone, device, problem, image, requested_date, requested_time, delivery_method) VALUES(?,?,?,?,?,?,?,?)");
  $stmt->bind_param('ssssssss', $customer,$phone,$device,$problem,$image_name,$date,$time,$delivery);
  $stmt->execute();
  json_out(['ok'=>true,'message'=>'ส่งแจ้งซ่อมเรียบร้อย']);
}

if($action === 'list'){
  $phone = $_GET['phone'] ?? '';
  if($phone){
    $stmt = $conn->prepare("SELECT * FROM repairs WHERE phone=? ORDER BY id DESC");
    $stmt->bind_param('s',$phone);
    $stmt->execute();
    $res = $stmt->get_result();
  } else {
    $res = $conn->query("SELECT * FROM repairs ORDER BY id DESC");
  }
  $rows = $res->fetch_all(MYSQLI_ASSOC);
  json_out($rows);
}

if($action==='approve'){
  $id=(int)($_POST['id']??0);
  $stmt=$conn->prepare("UPDATE repairs SET approved='อนุมัติ', status='รอซ่อม' WHERE id=?");
  $stmt->bind_param('i',$id);
  $stmt->execute();
  json_out(['ok'=>true,'message'=>'คุณอนุมัติราคาซ่อมเรียบร้อย']);
}

if($action === 'update'){
  $id = (int)($_POST['id'] ?? 0);
  $status = $_POST['status'] ?? '';
  $price_offer = isset($_POST['price_offer']) ? (float)$_POST['price_offer'] : 0;
  $allowed_status = ['รออนุมัติราคาซ่อม','รอซ่อม','กำลังซ่อม','เสร็จสิ้น','ยกเลิก'];
  if(!in_array($status,$allowed_status,true)) json_out(['ok'=>false,'message'=>'สถานะไม่ถูกต้อง']);
  $stmt = $conn->prepare("UPDATE repairs SET status=?, price_offer=? WHERE id=?");
  $stmt->bind_param('sdi',$status,$price_offer,$id);
  $stmt->execute();
  json_out(['ok'=>true,'message'=>'อัปเดตเรียบร้อย']);
}
?>
