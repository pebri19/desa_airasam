<?php
// Kita coba koneksi manual tanpa CodeIgniter
echo "<h2>Sedang mencoba menghubungkan...</h2>";

try {
    // Coba pakai 127.0.0.1
    $conn = new mysqli("127.0.0.1", "root", "", "db_airasam", 3306);
    
    if ($conn->connect_error) {
        die("<h1 style='color:red'>GAGAL KONEK (IP): " . $conn->connect_error . "</h1>");
    }
    echo "<h1 style='color:green'>BERHASIL KONEK KE DATABASE! (Via 127.0.0.1)</h1>";
    
} catch (Exception $e) {
    echo "<h1 style='color:red'>ERROR: " . $e->getMessage() . "</h1>";
}
?>