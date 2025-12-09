<?php
// src/AlasanReturRepository.php (FIX: Nama Tabel dan Update)

class AlasanReturRepository
{
    private $conn;
    // FIX: Menggunakan nama tabel yang benar sesuai standar database Anda
    private $table = 'Alasan_Retur'; 

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM " . $this->table);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE id_alasan = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA
    public function updateData(string $id, string $alasanRetur)
    {
        $cleaned_id = trim($id);
        // FIX: Menggunakan nama kolom yang benar: Alasan_Retur
        $sql = "UPDATE " . $this->table . " SET Alasan_Retur = :alasan WHERE id_alasan = :id"; 
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            'alasan' => $alasanRetur,
            'id' => $cleaned_id
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_alasan = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>