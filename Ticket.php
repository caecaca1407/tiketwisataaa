<?php
class Ticket {
    private $conn;
    private $table = "tickets";

    public $id;
    public $nama_pengunjung;
    public $tanggal_kunjungan;
    public $jumlah_tiket;
    public $harga_per_tiket = 150000; // harga tiket tetap
    public $total_harga;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function orderTicket() {
        try {
            // Hitung total harga
            $total = $this->jumlah_tiket * $this->harga_per_tiket;

            // Simpan data tiket ke tabel tickets
            $query = "INSERT INTO tickets (nama_pengunjung, tanggal_kunjungan, jumlah_tiket, total_harga)
                      VALUES (:nama, :tanggal, :jumlah, :total)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nama', $this->nama_pengunjung);
            $stmt->bindParam(':tanggal', $this->tanggal_kunjungan);
            $stmt->bindParam(':jumlah', $this->jumlah_tiket);
            $stmt->bindParam(':total', $total);
            $stmt->execute();

            // Ambil ID tiket terakhir yang baru disimpan
            $id_tiket = $this->conn->lastInsertId();

            // Simpan juga ke tabel invoice
            $invoiceQuery = "INSERT INTO invoice (id_tiket, nama_pengunjung, total_harga)
                             VALUES (:id_tiket, :nama, :total)";
            $invoiceStmt = $this->conn->prepare($invoiceQuery);
            $invoiceStmt->bindParam(':id_tiket', $id_tiket);
            $invoiceStmt->bindParam(':nama', $this->nama_pengunjung);
            $invoiceStmt->bindParam(':total', $total);
            $invoiceStmt->execute();

            return true;
        } catch (PDOException $e) {
            error_log("Error orderTicket: " . $e->getMessage());
            echo "<pre>Error orderTicket: " . $e->getMessage() . "</pre>";
            return false;
        }
    }
}
?>
