<?php
class User {
    private $conn;
    private $table = "users";

    public $id;
    public $username;
    public $password;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ==================== REGISTER ====================
    public function register() {
        // Jika role tidak diisi, gunakan default 'user'
        if (empty($this->role)) {
            $this->role = 'user';
        }

        $query = "INSERT INTO " . $this->table . " (username, password, role) 
                  VALUES (:username, :password, :role)";
        $stmt = $this->conn->prepare($query);

        // Enkripsi password
        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);

        // Binding parameter
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":role", $this->role);

        // Eksekusi query dan kembalikan hasilnya
        return $stmt->execute();
    }

    // ==================== LOGIN ====================
    public function login() {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $this->username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Cek password terenkripsi
        if ($user && password_verify($this->password, $user['password'])) {
            return $user; // kembalikan data user (termasuk role)
        }

        // Cek jika password belum di-hash (misalnya akun lama)
        if ($user && $this->password === $user['password']) {
            return $user;
        }

        return false;
    }
}
?>
