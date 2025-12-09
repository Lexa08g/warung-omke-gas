<?php
// src/PembelianRepository.php (Kode Final)

class PembelianRepository
{
    private $conn;
    private $table = 'Pembelian';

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
        $sql = "SELECT * FROM " . $this->table . " WHERE id_pembelian = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA (FIX: Membersihkan ID PK di klausa WHERE)
    public function updateData(string $id, int $newJumlah, float $newHarga, string $supplierId, string $produkId)
    {
        $cleaned_id = trim($id); // FIX: Membersihkan ID PK
        
        $sql = "UPDATE Pembelian 
                SET Jumlah = :new_jml, 
                    Harga = :new_hrg, 
                    id_supplier = :supp_id, 
                    id_produk = :prod_id 
                WHERE id_pembelian = :id";
                
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'new_jml' => $newJumlah,
            'new_hrg' => $newHarga,
            'supp_id' => $supplierId,
            'prod_id' => $produkId,
            'id' => $cleaned_id // Menggunakan ID yang sudah bersih
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_pembelian = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>