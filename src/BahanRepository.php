<?php
class BahanRepository
{
    private $conn;
    private $table = 'Bahan';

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
        $sql = "SELECT * FROM " . $this->table . " WHERE id_bahan = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA
    public function updateData(string $id, string $namaBahan)
    {
        $sql = "UPDATE Bahan SET Nama_Bahan = :nama WHERE id_bahan = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            'nama' => $namaBahan,
            'id' => $id
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_bahan = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>