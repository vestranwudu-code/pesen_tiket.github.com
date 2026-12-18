
<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

$valid = [
    'Menunggu Verifikasi',
    'Lunas',
    'Ditolak'
];

if (!in_array($status, $valid, true)) {
    die("Status tidak valid!");
}

mysqli_begin_transaction($conn);

try {

    $stmt = mysqli_prepare($conn,
        "SELECT destinasi_id, jumlah, status
         FROM transaksi WHERE id=? FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$trx) {
        throw new Exception("Transaksi tidak ditemukan!");
    }

    $lama = $trx['status'];
    $dest = (int)$trx['destinasi_id'];
    $jumlah = (int)$trx['jumlah'];

    if ($lama != 'Lunas' && $status == 'Lunas') {

        $stmt = mysqli_prepare($conn,
            "UPDATE destinasi
             SET kuota = kuota - ?
             WHERE id = ? AND kuota >= ?"
        );

        mysqli_stmt_bind_param($stmt, "iii", $jumlah, $dest, $jumlah);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) != 1) {
            throw new Exception("Kuota tiket tidak mencukupi!");
        }
    }

    if ($lama == 'Lunas' && $status != 'Lunas') {

        $stmt = mysqli_prepare($conn,
            "UPDATE destinasi
             SET kuota = kuota + ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $jumlah, $dest);
        mysqli_stmt_execute($stmt);
    }

    $stmt = mysqli_prepare($conn,
        "UPDATE transaksi SET status=? WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);

    header("Location: index.php");
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);
    die("Gagal: " . htmlspecialchars($e->getMessage()));
}
?>
