<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');          // ganti '0' di server production
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/error.log');

// Handler global: error PHP (notice, warning, dll) diubah jadi Exception
set_error_handler(function (int $no, string $msg, string $file, int $line): bool {
    if (!(error_reporting() & $no)) {
        return false;                    // error ini sedang dimatikan
    }
    throw new ErrorException($msg, 0, $no, $file, $line);
});

// Handler terakhir untuk exception yang tidak tertangkap
set_exception_handler(function (Throwable $e): void {
    error_log($e->getMessage() . ' di ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo "Terjadi kesalahan pada sistem. Silakan coba lagi nanti.";
});


function cekNilai($a): string
{
    // Error handling: pastikan input berupa angka
    if (!is_numeric($a)) {
        throw new InvalidArgumentException("Nilai harus berupa angka, diberikan: " . var_export($a, true));
    }

    if ($a > 0) {
        $status = "A lebih besar dari 0";
    } else if ($a < 0) {
        $status = "A lebih kecil dari 0";
    } else {
        $status = "A sama dengan 0";
    }

    return $status;
}


$fileFunction = __DIR__ . '/function.php';

if (!file_exists($fileFunction)) {
    // Buat otomatis agar contoh bisa langsung jalan
    file_put_contents($fileFunction, "<?php\nfunction jumlah(\$a, \$b)\n{\n    return \$a + \$b;\n}\n");
}
require_once $fileFunction;              // require: berhenti jika file tidak ada

function hitungJumlah($a, $b)
{
    if (!function_exists('jumlah')) {
        throw new RuntimeException("Function jumlah() tidak ditemukan. Cek include file function.php");
    }
    if (!is_numeric($a) || !is_numeric($b)) {
        throw new InvalidArgumentException("Parameter harus berupa angka.");
    }
    return jumlah($a, $b);
}


function cekKurung(int $a): string
{
    if ($a > 1) {
        return "Nilai A lebih dari 1";
    }                                    // <- kurung penutup tidak boleh lupa
    return "Nilai A tidak lebih dari 1";
}


function ambilParameter(): int
{
    // Cara 1: isset()
    if (isset($_GET['test'])) {
        $test = (int) $_GET['test'];
    } else {
        $test = 0;                       // nilai default
    }

    
    return $test;
}


function prosesBerat(int $batasDetik = 120): string
{
    set_time_limit($batasDetik);         // 0 = tanpa batas (hindari)
    $mulai = microtime(true);

    for ($i = 0; $i < 1000000; $i++) {
        // Proteksi manual: hentikan jika terlalu lama
        if ((microtime(true) - $mulai) > $batasDetik - 5) {
            throw new RuntimeException("Proses dihentikan: mendekati batas waktu eksekusi.");
        }
    }
    return "Proses selesai dalam " . round(microtime(true) - $mulai, 3) . " detik";
}


function uploadFile(string $field, string $folderTujuan, int $maxBytes = 80 * 1024 * 1024): string
{
    if (!isset($_FILES[$field])) {
        throw new RuntimeException("Tidak ada file yang dikirim.");
    }

    $file = $_FILES[$field];

    $pesanError = [
        UPLOAD_ERR_INI_SIZE   => "Ukuran file melebihi upload_max_filesize di php.ini.",
        UPLOAD_ERR_FORM_SIZE  => "Ukuran file melebihi MAX_FILE_SIZE pada form HTML.",
        UPLOAD_ERR_PARTIAL    => "File hanya terupload sebagian.",
        UPLOAD_ERR_NO_FILE    => "Tidak ada file yang dipilih.",
        UPLOAD_ERR_NO_TMP_DIR => "Folder temporary tidak ditemukan.",
        UPLOAD_ERR_CANT_WRITE => "Gagal menulis file ke disk.",
        UPLOAD_ERR_EXTENSION  => "Upload dihentikan oleh ekstensi PHP.",
    ];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException($pesanError[$file['error']] ?? "Error upload tidak diketahui.");
    }

    if ($file['size'] > $maxBytes) {
        throw new RuntimeException("Ukuran file terlalu besar (maks " . ($maxBytes / 1024 / 1024) . " MB).");
    }

    $ekstensiBoleh = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, $ekstensiBoleh, true)) {
        throw new RuntimeException("Tipe file ." . $ekstensi . " tidak diizinkan.");
    }

    if (!is_dir($folderTujuan) && !mkdir($folderTujuan, 0755, true)) {
        throw new RuntimeException("Folder tujuan tidak dapat dibuat.");
    }

    $namaBaru = uniqid('upload_', true) . '.' . $ekstensi;   // hindari nama bentrok
    $tujuan   = rtrim($folderTujuan, '/') . '/' . $namaBaru;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        throw new RuntimeException("Gagal memindahkan file yang diupload.");
    }

    return $namaBaru;
}


echo "<pre>\n";

try {
    echo "1. IF/ELSE      : " . cekNilai(5) . "\n";
    echo "   Input salah  : ";
    try {
        cekNilai("abc");
    } catch (InvalidArgumentException $e) {
        echo "ERROR -> " . $e->getMessage() . "\n";
    }

    echo "2. Function     : jumlah(9, 10) = " . hitungJumlah(9, 10) . "\n";
    echo "3. Kurung       : " . cekKurung(5) . "\n";
    echo "4. Undefined idx: test = " . ambilParameter() . "\n";
    echo "5. Exec time    : " . prosesBerat(30) . "\n";

    // Contoh variabel yang belum didefinisikan -> ditangkap sebagai ErrorException
    echo "6. Undefined var: ";
    try {
        echo $belumAda;                  // memicu Warning -> jadi Exception
    } catch (ErrorException $e) {
        echo "Tertangkap -> " . $e->getMessage() . "\n";
    }

    echo "7. Upload       : ";
    try {
        uploadFile('berkas', __DIR__ . '/uploads');
    } catch (RuntimeException $e) {
        echo "ERROR -> " . $e->getMessage() . "\n";
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "\n";
} finally {
    echo "\nSelesai.\n";
}

echo "</pre>\n";

