
<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil transaksi
$query = mysqli_query($conn, "
    SELECT transaksi.*, destinasi.nama AS tujuan
    FROM transaksi
    JOIN destinasi
    ON transaksi.destinasi_id = destinasi.id
    ORDER BY transaksi.id DESC
");

// Statistik
$totalTransaksi = mysqli_num_rows($query);

$totalLunas = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM transaksi WHERE status='Lunas'"));

$totalMenunggu = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM transaksi WHERE status='Menunggu Verifikasi'"));

$totalDitolak = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM transaksi WHERE status='Ditolak'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin | VSTRANS LABUAN BAJO</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

/* HEADER */
header {
    background: linear-gradient(135deg, #0f172a, #1d4ed8);
    padding: 25px 40px;
    color: white;
}

.header-logo {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-logo img {
    width: 75px;
    height: 75px;
    object-fit: contain;
    background: white;
    border-radius: 12px;
    padding: 5px;
}

.header-logo h1 {
    font-size: 27px;
}

.header-logo p {
    margin-top: 8px;
    color: #cbd5e1;
}

/* CONTAINER */
.container {
    max-width: 1400px;
    margin: 30px auto;
    padding: 0 25px;
}

/* TOP */
.top-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.top-section h2 {
    font-size: 25px;
}

.subtitle {
    color: #64748b;
    margin-top: 8px;
}

/* BUTTON */
.btn {
    display: inline-block;
    padding: 11px 17px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-weight: bold;
    font-size: 13px;
}

.btn-back {
    background: #e2e8f0;
    color: #334155;
}

.btn-logout {
    background: #dc2626;
    color: white;
}

.btn-save {
    background: #2563eb;
    color: white;
    margin-top: 8px;
}

.btn:hover {
    opacity: 0.85;
}

/* STATISTIK */
.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 23px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    border-left: 5px solid #2563eb;
}

.stat-card h3 {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 28px;
}

.stat-card i {
    color: #2563eb;
    margin-right: 7px;
}

.green {
    border-left-color: #16a34a;
}

.green i {
    color: #16a34a;
}

.orange {
    border-left-color: #d97706;
}

.orange i {
    color: #d97706;
}

.red {
    border-left-color: #dc2626;
}

.red i {
    color: #dc2626;
}

/* CARD */
.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.card h3 {
    margin-bottom: 22px;
}

/* TABLE */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th {
    background: #1e293b;
    color: white;
    padding: 15px 12px;
    text-align: left;
    font-size: 13px;
}

td {
    padding: 14px 12px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 13px;
}

tr:hover td {
    background: #f8fafc;
}

/* STATUS */
.status {
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    display: inline-block;
}

.menunggu {
    background: #fef3c7;
    color: #92400e;
}

.lunas {
    background: #dcfce7;
    color: #166534;
}

.ditolak {
    background: #fee2e2;
    color: #991b1b;
}

/* FORM */
select {
    width: 165px;
    padding: 9px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    background: white;
}

/* BUKTI */
.bukti {
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
    font-size: 13px;
}

/* RESPONSIVE */
@media(max-width: 850px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 500px) {
    header {
        padding: 20px;
    }

    .header-logo img {
        width: 55px;
        height: 55px;
    }

    .header-logo h1 {
        font-size: 18px;
    }

    .header-logo p {
        font-size: 10px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .container {
        padding: 0 15px;
    }

    .card {
        padding: 15px;
    }
}
</style>
</head>

<body>

<!-- HEADER LOGO -->
<header>
    <div class="header-logo">

        <img src="vstrans.jpeg" alt="Logo VSTRANS">

        <div>
            <h1>VSTRANS LABUAN BAJO</h1>
            <p>ADMINISTRATOR DASHBOARD | SISTEM PEMESANAN TIKET WISATA</p>
        </div>

    </div>
</header>

<div class="container">

    <!-- JUDUL -->
    <div class="top-section">

        <div>
            <h2>Dashboard Admin</h2>

            <p class="subtitle">
                Selamat datang,
                <?php echo htmlspecialchars($_SESSION['admin']); ?>!
                Kelola transaksi pemesanan tiket di sini.
            </p>
        </div>

        <div>
            <button onclick="history.back()" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>

            <a href="logout.php" class="btn btn-logout"
            onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

    </div>

    <!-- STATISTIK -->
    <div class="stats">

        <div class="stat-card">
            <h3><i class="fas fa-ticket-alt"></i> Total Transaksi</h3>
            <h2><?php echo $totalTransaksi; ?></h2>
        </div>

        <div class="stat-card green">
            <h3><i class="fas fa-check-circle"></i> Tiket Lunas</h3>
            <h2><?php echo $totalLunas; ?></h2>
        </div>

        <div class="stat-card orange">
            <h3><i class="fas fa-clock"></i> Menunggu Verifikasi</h3>
            <h2><?php echo $totalMenunggu; ?></h2>
        </div>

        <div class="stat-card red">
            <h3><i class="fas fa-times-circle"></i> Transaksi Ditolak</h3>
            <h2><?php echo $totalDitolak; ?></h2>
        </div>

    </div>

    <!-- TABEL TRANSAKSI -->
    <div class="card">

        <h3>
            <i class="fas fa-list"></i>
            Manajemen Transaksi Pemesanan
        </h3>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Destinasi</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;

                while ($data = mysqli_fetch_assoc($query)) {

                    $statusClass = 'menunggu';

                    if ($data['status'] == 'Lunas') {
                        $statusClass = 'lunas';
                    } elseif ($data['status'] == 'Ditolak') {
                        $statusClass = 'ditolak';
                    }
                ?>

                <tr>
                    <td><?php echo $no++; ?></td>

                    <td>
                        <strong>
                            <?php echo htmlspecialchars($data['nama']); ?>
                        </strong>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['email']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['tujuan']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['jumlah']); ?>
                    </td>

                    <td>
                        <strong>
                            Rp <?php echo number_format($data['total'],0,',','.'); ?>
                        </strong>
                    </td>

                    <td>
                        <?php if (!empty($data['bukti'])) { ?>
                            <a class="bukti" target="_blank"
                            href="../uploads/<?php echo rawurlencode($data['bukti']); ?>">
                                <i class="fas fa-image"></i> Lihat Bukti
                            </a>
                        <?php } else { ?>
                            Tidak ada
                        <?php } ?>
                    </td>

                    <td>
                        <span class="status <?php echo $statusClass; ?>">
                            <?php echo htmlspecialchars($data['status']); ?>
                        </span>
                    </td>

                    <td>
                        <form action="update_status.php" method="POST">

                            <input type="hidden" name="id"
                            value="<?php echo (int)$data['id']; ?>">

                            <select name="status">

                                <option value="Menunggu Verifikasi"
                                <?php if ($data['status'] == 'Menunggu Verifikasi') echo 'selected'; ?>>
                                    Menunggu Verifikasi
                                </option>

                                <option value="Lunas"
                                <?php if ($data['status'] == 'Lunas') echo 'selected'; ?>>
                                    Lunas
                                </option>

                                <option value="Ditolak"
                                <?php if ($data['status'] == 'Ditolak') echo 'selected'; ?>>
                                    Ditolak
                                </option>

                            </select>

                            <br>

                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save"></i> Simpan
                            </button>

                        </form>
                    </td>
                </tr>

                <?php } ?>

                <?php if ($totalTransaksi == 0) { ?>
                    <tr>
                        <td colspan="9" style="text-align:center;padding:30px;">
                            Belum ada transaksi pemesanan.
                        </td>
                    </tr>
                <?php } ?>

            </table>

        </div>
    </div>

</div>

<footer>
    &copy; <?php echo date('Y'); ?>
    VSTRANS LABUAN BAJO. All Rights Reserved.
</footer>

</body>
</html>
