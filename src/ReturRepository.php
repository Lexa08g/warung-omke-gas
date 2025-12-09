<?php
class ReturRepository
{
    private $conn;
    private $table = 'Retur';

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
        $sql = "SELECT * FROM " . $this->table . " WHERE id_retur = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // [U] UPDATE DATA
    public function updateData(string $id, string $penjualanId, string $tglRetur, int $jumlahRetur, string $alasanId)
    {
        $sql = "UPDATE Retur SET id_penjualan = :penjualan_id, Tgl_retur = :tgl, Jumlah_Retur = :jml, id_alasan = :alasan_id WHERE id_retur = :id";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            'penjualan_id' => $penjualanId,
            'tgl' => $tglRetur,
            'jml' => $jumlahRetur,
            'alasan_id' => $alasanId,
            'id' => $id
        ]);
    }
    
    // [D] DELETE DATA
    public function deleteData(string $id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id_retur = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>