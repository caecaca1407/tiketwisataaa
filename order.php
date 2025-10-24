<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";
require_once "../classes/Ticket.php";

$db = new Database();
$conn = $db->connect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ticket = new Ticket($conn);
    $ticket->nama_pengunjung = $_SESSION['user'];
    $ticket->tanggal_kunjungan = $_POST['tanggal'];
    $ticket->jumlah_tiket = $_POST['jumlah'];

    if ($ticket->orderTicket()) {
        echo "<script>alert('🎉 Pemesanan berhasil! Silakan cek invoice Anda.'); window.location='invoice.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal memesan tiket! Silakan coba lagi.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesan Tiket - Taman Safari Indonesia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #a0e9ff, #bff6c3);
    font-family: 'Poppins', sans-serif;
}
.card {
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.card:hover {
    transform: scale(1.02);
}
.btn-custom {
    background-color: #007b5e;
    border: none;
    transition: background 0.3s;
}
.btn-custom:hover {
    background-color: #009b6d;
}
.logo {
    width: 100px;
    border-radius: 50%;
}
header {
    text-align: center;
    margin-bottom: 30px;
}
footer {
    margin-top: 30px;
    text-align: center;
    color: #555;
}
</style>
</head>

<body>
<div class="container mt-5">
    <header>
        <img src="https://upload.wikimedia.org/wikipedia/id/1/1d/Taman_Safari_Indonesia_logo.png" alt="Logo Taman Safari" class="logo mb-3">
        <h2 class="fw-bold text-success">🎫 Pemesanan Tiket Taman Safari Indonesia</h2>
        <p class="text-muted">Nikmati petualangan seru bersama hewan-hewan eksotis 🌿🦁</p>
    </header>

    <div class="card mx-auto p-4" style="max-width: 500px;">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pengunjung</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']); ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Kunjungan</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Tiket</label>
                <input type="number" name="jumlah" class="form-control" min="1" max="10" required>
                <small class="text-muted">Harga per tiket: <strong>Rp 150.000</strong></small>
            </div>

            <button type="submit" class="btn btn-custom w-100 text-white fw-semibold">Pesan Sekarang 🚀</button>
        </form>

    </div>

    <footer>
        <p>© <?= date("Y"); ?> Taman Safari Indonesia | <small>All rights reserved</small></p>
    </footer>
</div>
</body>
</html>
