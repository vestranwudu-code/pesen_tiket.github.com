
<?php
$nomor = (int)($_GET['id'] ?? 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Berhasil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="card">

        <h2>Pemesanan Berhasil!</h2>

        <p>Terima kasih telah memesan tiket.</p>

        <p>
            Nomor Pesanan:
            <b>#<?php echo $nomor; ?></b>
        </p>

        <p>Status: Menunggu Verifikasi</p>

        <a href="index.php" class="btn">
            Kembali ke Beranda
        </a>

    </div>

</div>

</body>
</html>
