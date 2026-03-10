<?php
/**
 * Koneksi Database - Interactive About Me Book
 * Database: au_aboutme
 */

$host = "localhost";
$username = "root";      // Default Laragon
$password = "";          // Default Laragon (kosong)
$database = "au_aboutme2";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset untuk mendukung karakter khusus
mysqli_set_charset($conn, "utf8mb4");

?>
