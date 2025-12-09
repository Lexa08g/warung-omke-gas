<?php
class ProdukRepository
{
    private $conn;
    private $table = 'Produk';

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
        $sql = "SELECT * FROM " . $this->table . " WHERE id_produk = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA (FIX: Memastikan $hargaJual adalah float)
    public function updateData(string $id, string $nama, string $keterangan, float $hargaJual, string $bahanId)
    {
        $sql = "UPDATE Produk SET Nama_Produk = :nama, Keterangan = :ket, Harga_Jual = :harga, id_bahan = :bahan_id WHERE id_produk = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            'nama' => $nama,
            'ket' => $keterangan,
            'harga' => $hargaJual,
            'bahan_id' => $bahanId,
            'id' => $id
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_produk = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>