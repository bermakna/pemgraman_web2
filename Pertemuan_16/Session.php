<?php
// session_error.php - Demo error "headers already sent" pada session_start()
error_reporting(E_ALL);
ini_set('display_errors', '1');

set_error_handler(function ($no, $msg, $file, $line) {
    throw new ErrorException($msg, 0, $no, $file, $line);
});

echo "Hallo...";            // SALAH: ada output sebelum session_start()

// Paksa output langsung terkirim (XAMPP biasanya memakai output_buffering sehingga error tidak muncul)
while (ob_get_level() > 0) {
    ob_end_flush();
}
flush();

try {
    if (headers_sent($file, $line)) {
        throw new RuntimeException("headers already sent (output dimulai di $file baris $line)");
    }
    session_start();
} catch (Throwable $e) {
    echo "<div style='border:1px solid #c00;background:#fee;padding:8px;margin:8px 0;font-family:monospace'>"
       . "<b>session_start() GAGAL</b><br>" . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "<p>Solusi: lihat <a href='session_benar.php'>MySQL.php</a></p>";