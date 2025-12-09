<?php
class PenjualanRepository
{
    private $conn;
    private $table = 'Penjualan';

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
        $sql = "SELECT * FROM " . $this->table . " WHERE id_penjualan = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA (FIX: Memastikan $jumlah adalah int)
    public function updateData(string $id, string $tgl, string $produkId, int $jumlah, string $warungId)
    {
        $sql = "UPDATE Penjualan SET Tgl_penjualan = :tgl, id_produk = :produk_id, Jumlah = :jml, id_warung = :warung_id WHERE id_penjualan = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            'tgl' => $tgl,
            'produk_id' => $produkId,
            'jml' => $jumlah,
            'warung_id' => $warungId,
            'id' => $id
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_penjualan = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>