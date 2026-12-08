<?php
// DEMO ERROR HANDLING - tiap kasus sengaja dibuat error lalu ditangkap dengan try...catch
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Ubah Warning/Notice menjadi Exception supaya bisa ditangkap
set_error_handler(function ($no, $msg, $file, $line) {
    throw new ErrorException($msg, 0, $no, $file, $line);
});

function tampil(string $judul, string $jenis, string $pesan): void
{
    echo "<div style='border:1px solid #c00;background:#fee;padding:8px;margin:8px 0;font-family:monospace'>";
    echo "<b>$judul</b><br>Jenis error : $jenis<br>Pesan      : " . htmlspecialchars($pesan) . "</div>";
}

function ok(string $judul, string $hasil): void
{
    echo "<div style='border:1px solid #090;background:#efe;padding:8px;margin:8px 0;font-family:monospace'>";
    echo "<b>$judul</b><br>Hasil : $hasil</div>";
}

/* 1. Parse error: IF ELSE salah (tanpa ; dan else tanpa if) */
try {
    eval('$a = 5; if ($a > 0) $status = "A lebih besar dari 0" else ($a < 0) $status = "kecil";');
} catch (ParseError $e) {
    tampil("1. IF ELSE yang salah (SALAH)", get_class($e), $e->getMessage());
}
// Versi benar
$a = 5;
if ($a > 0) {
    $status = "A lebih besar dari 0";
} else if ($a < 0) {
    $status = "A lebih kecil dari 0";
} else {
    $status = "A sama dengan 0";
}
ok("1. IF ELSE yang benar", $status);

/* 2. Call to undefined function */
try {
    echo jumlahkan(9, 10);   // nama function ini tidak pernah dibuat
} catch (Error $e) {
    tampil("2. Function belum didefinisikan / belum di-include", get_class($e), $e->getMessage());
}
function jumlah($x, $y) { return $x + $y; }   // versi benar: function sudah ada
ok("2. Function sudah ada", "jumlah(9, 10) = " . jumlah(9, 10));

/* 3. Kurung kurawal tidak ditutup */
try {
    eval('if (1 > 0) { echo "halo";');
} catch (ParseError $e) {
    tampil("3. Kurung kurawal kurang (SALAH)", get_class($e), $e->getMessage());
}

/* 4. Undefined variable */
try {
    if ($belumAda > 0) { }
} catch (ErrorException $e) {
    tampil("4. Undefined variable", get_class($e), $e->getMessage());
}
$b = 10;                                         // versi benar: variabel didefinisikan dulu
ok("4. Variabel sudah didefinisikan", "b = $b");

/* 5. Undefined index (array / $_GET) */
try {
    if ($_GET['test'] == 0) { }
} catch (ErrorException $e) {
    tampil("5. Undefined index (\$_GET['test'])", get_class($e), $e->getMessage());
}
$test = $_GET['test'] ?? 0;                      // versi benar
ok("5. Pakai isset / ??", "test = $test");

/* 6. Maximum execution time (dibatasi 1 detik agar cepat) */
set_time_limit(1);
$mulai = microtime(true);
$batasDemo = 1;
while (true) {
    if (microtime(true) - $mulai > $batasDemo) {
        tampil("6. Maximum execution time", "RuntimeException (simulasi)", "Maximum execution time of 1 seconds exceeded");
        break;
    }
}
set_time_limit(30);

/* 7. Upload file gagal */
$fileUpload = ['name' => 'video.mp4', 'error' => UPLOAD_ERR_INI_SIZE, 'size' => 0];   // simulasi
try {
    if ($fileUpload['error'] === UPLOAD_ERR_INI_SIZE) {
        throw new RuntimeException("File terlalu besar, melebihi upload_max_filesize di php.ini");
    }
} catch (RuntimeException $e) {
    tampil("7. Upload file gagal", get_class($e), $e->getMessage());
}