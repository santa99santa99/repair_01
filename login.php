<?php
session_start();
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $user = $_POST['username'] ?? '';
  $pass = $_POST['password'] ?? '';
  if($user==='admin' && $pass==='1234'){
    $_SESSION['admin_logged_in']=true;
    header('Location: admin.php');
    exit;
  } else {
    $error='ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
  }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login">
<h2>🔧 เข้าสู่ระบบ Admin</h2>
<?php if($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
<label>Username</label>
<input type="text" name="username" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit">เข้าสู่ระบบ</button>
</form>
</div>
</body>
</html>
