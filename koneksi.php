
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_vstrans";

// Membuat koneksi
$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
