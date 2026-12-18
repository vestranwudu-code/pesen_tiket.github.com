
<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

$query = mysqli_query($conn,
    "SELECT * FROM destinasi WHERE id=$id"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Destinasi tidak ditemukan!");
}

$error = "";

if (isset($_POST['pesan'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $jumlah = (int)$_POST['jumlah'];

    if ($nama == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $jumlah < 1) {
        $error = "Data pemesanan tidak valid!";
    } elseif ($jumlah > $data['kuota']) {
        $error = "Kuota tiket tidak mencukupi!";
    } elseif ($_FILES['bukti']['error'] != 0) {
        $error = "Silakan upload bukti pembayaran!";
    } else {

        $file = $_FILES['bukti'];

        $tipe = mime_content_type($file['tmp_name']);

        $format = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        if (!isset($format[$tipe])) {

            $error = "Format harus JPG, JPEG, atau PNG!";

        } elseif ($file['size'] > 2 * 1024 * 1024) {

            $error = "Ukuran file maksimal 2 MB!";

        } else {

            if (!is_dir("uploads")) {
                mkdir("uploads", 0755, true);
            }

            $namaFile = bin2hex(random_bytes(12))
                . "." . $format[$tipe];

            $lokasi = "uploads/" . $namaFile;

            if (move_uploaded_file($file['tmp_name'], $lokasi)) {

                $total = $data['harga'] * $jumlah;

                $stmt = mysqli_prepare($conn,
                    "INSERT INTO transaksi
                    (destinasi_id,nama,email,jumlah,total,bukti)
                    VALUES (?,?,?,?,?,?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "issiis",
                    $id,
                    $nama,
                    $email,
                    $jumlah,
                    $total,
                    $namaFile
                );

                if (mysqli_stmt_execute($stmt)) {

                    $nomor = mysqli_insert_id($conn);

                    header("Location: sukses.php?id=" . $nomor);
                    exit;

                } else {

                    unlink($lokasi);
                    $error = "Pemesanan gagal disimpan!";
                }

            } else {

                $error = "Upload file gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="card">

        <h2>Form Pemesanan Tiket</h2>

        <h3><?php echo htmlspecialchars($data['nama']); ?></h3>

        <p>
            Harga:
            Rp <?php echo number_format($data['harga'],0,',','.'); ?>
        </p>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Jumlah Tiket</label>
            <input type="number" name="jumlah"
                   min="1"
                   max="<?php echo $data['kuota']; ?>"
                   required>

            <label>Bukti Pembayaran</label>
            <input type="file" name="bukti"
                   accept=".jpg,.jpeg,.png" required>

            <button type="submit" name="pesan" class="btn">
                Kirim Pemesanan
            </button>

        </form>

        <br>
        <a href="index.php">Kembali</a>

    </div>

</div>

</body>
</html>
