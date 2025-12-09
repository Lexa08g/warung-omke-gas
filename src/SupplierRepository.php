<?php
class SupplierRepository
{
    private $conn;
    private $table = 'Supplier';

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
        $sql = "SELECT * FROM " . $this->table . " WHERE id_supplier = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA
    public function updateData(string $id, string $namaSupplier)
    {
        $sql = "UPDATE Supplier SET Nama_Supplier = :nama WHERE id_supplier = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            'nama' => $namaSupplier,
            'id' => $id
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_supplier = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>