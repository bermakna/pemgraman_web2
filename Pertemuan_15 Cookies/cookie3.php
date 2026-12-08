<?php
// cookie3.php - Penghapusan Cookies
// Set waktu kedaluwarsa ke masa lalu (1 jam yang lalu), path harus sama dengan saat dibuat
setcookie("username", "", time() - 3600, "/");
setcookie("namalengkap", "", time() - 3600, "/");
// Hapus juga dari array saat ini agar langsung tidak terbaca
unset($_COOKIE['username'], $_COOKIE['namalengkap']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Penghapusan Cookies</title></head>
<body>
<h1>Cookie Berhasil dihapus.</h1>
<h2>Klik <a href="cookie1.php">di sini</a> untuk penciptaan cookies</h2>
<h2>Klik <a href="cookie2.php">di sini</a> untuk pemeriksaan cookies</h2>
</body>
</html>