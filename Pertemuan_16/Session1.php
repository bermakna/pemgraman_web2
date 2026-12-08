<?php
// session_benar.php - session_start() diletakkan PALING ATAS, sebelum echo / HTML / include
session_start();

// include file yang berisi echo / HTML harus SETELAH session_start()
// include "header.php";

$_SESSION['login'] = 'rahadian';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Session Benar</title></head>
<body>
<div style="border:1px solid #090;background:#efe;padding:8px;font-family:monospace">
    <b>session_start() BERHASIL</b><br>
    Session ID : <?= htmlspecialchars(session_id()) ?><br>
    Login      : <?= htmlspecialchars($_SESSION['login']) ?>
</div>
</body>
</html>