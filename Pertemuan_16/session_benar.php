<?php
// mysql_error.php - Error handling query MySQL
// Catatan: fungsi mysql_query(), mysql_fetch_array(), mysql_num_rows() di PPT sudah DIHAPUS
// sejak PHP 7. Gantinya memakai MySQLi (mysqli_*), dan error ditangkap dengan try...catch.

// Aktifkan mode exception: setiap error MySQL otomatis menjadi mysqli_sql_exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function box(string $judul, string $isi, bool $error): void
{
    $warna = $error ? "border:1px solid #c00;background:#fee" : "border:1px solid #090;background:#efe";
    echo "<div style='$warna;padding:8px;margin:8px 0;font-family:monospace'><b>$judul</b><br>"
       . htmlspecialchars($isi) . "</div>";
}

try {
    // Ganti user/password sesuai XAMPP Anda (default: root tanpa password)
    $koneksi = new mysqli("localhost", "root", "", "");
} catch (mysqli_sql_exception $e) {
    box("Koneksi database gagal", $e->getMessage(), true);
    exit;
}

/* 1. Query SALAH (nama tabel tidak ada / salah tulis) */
$query = "SELECT * FROM information_schema.tabel_salah";
try {
    $hasil = $koneksi->query($query);
    $baris = $hasil->fetch_array();                  // di PPT: mysql_fetch_array()
    box("Query 1", "Berhasil", false);
} catch (mysqli_sql_exception $e) {
    // Ini pengganti: mysql_query($query) or die(mysql_error());
    box("Query 1 GAGAL: $query", "Pesan MySQL: " . $e->getMessage(), true);
}

/* 2. Query SALAH (sintaks: kurang tanda petik untuk string) */
$query = "SELECT * FROM information_schema.tables WHERE table_schema = mysql";
try {
    $koneksi->query($query);
    box("Query 2", "Berhasil", false);
} catch (mysqli_sql_exception $e) {
    box("Query 2 GAGAL: $query", "Pesan MySQL: " . $e->getMessage(), true);
}

/* 3. Query BENAR + cek hasil sebelum dipakai (pengganti mysql_num_rows) */
$query = "SELECT schema_name FROM information_schema.schemata";
try {
    $hasil = $koneksi->query($query);
    if ($hasil->num_rows > 0) {                      // di PPT: mysql_num_rows()
        $daftar = [];
        while ($baris = $hasil->fetch_array()) {
            $daftar[] = $baris['schema_name'];
        }
        box("Query 3 BERHASIL: $query", $hasil->num_rows . " database: " . implode(", ", $daftar), false);
    } else {
        box("Query 3", "Data kosong", false);
    }
} catch (mysqli_sql_exception $e) {
    box("Query 3 GAGAL", $e->getMessage(), true);
}

$koneksi->close();