<?php
// cookie1.php - Pembuatan Cookies
// setcookie() harus dipanggil SEBELUM ada output HTML apa pun
$value  = 'rahadian';
$value2 = 'rahadi ramelan';

// Cookie tanpa waktu kedaluwarsa: hilang saat browser ditutup
$ok1 = setcookie("username", $value, 0, "/");
// Cookie dengan waktu kedaluwarsa 1 jam
$ok2 = setcookie("namalengkap", $value2, time() + 3600, "/");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pembuatan Cookies</title></head>
<body>
<?php if ($ok1 && $ok2): ?>
    <h1>Ini halaman pengesetan cookie</h1>
<?php else: ?>
    <h1>Cookie gagal dibuat (output sudah terkirim sebelum setcookie)</h1>
<?php endif; ?>
<h2>Klik <a href="cookie2.php">di sini</a> untuk pemeriksaan cookies</h2>
</body>
</html>