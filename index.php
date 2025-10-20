<?php
// Ini adalah komentar (tidak dijalankan)
// Program PHP pertamamu!

echo "Hello World!";
echo "<br>"; // <br> = line break di HTML

// Menampilkan dengan tag HTML
echo "<h1>Selamat Datang di PHP!</h1>";
echo "<p>saya sedang belajar programming</p>";

// Variable pertama
$nama = "Syafiul"; // Ganti dengan nama kamu
$umur = 23;     // Ganti dengan umur kamu

echo "<h2>Perkenalan</h2>";
echo "Nama: " . $nama . "<br>";
echo "Umur: " . $umur . " tahun<br>";

// Operasi matematika sederhana
$angka1 = 10;
$angka2 = 5;

echo "<h2>Operasi Matematika</h2>";
echo "$angka1 + $angka2 = " . ($angka1 + $angka2) . "<br>";
echo "$angka1 - $angka2 = " . ($angka1 - $angka2) . "<br>";
echo "$angka1 * $angka2 = " . ($angka1 * $angka2) . "<br>";
echo "$angka1 / $angka2 = " . ($angka1 / $angka2) . "<br>";

// Bonus: Tanggal hari ini
echo "<h2>Info Sistem</h2>";
echo "Hari ini: " . date("d F Y") . "<br>";
echo "Jam: " . date("H:i:s") . "<br>";

// var_dump() untuk debugging (lihat tipe data)
echo "<h2>Debug Info</h2>";
echo "Tipe data \$nama: ";
var_dump($nama);
echo "<br>";
echo "Tipe data \$umur: ";
var_dump($umur);
?>