<?php
// src/UnitOfWork.php

class UnitOfWork
{
    private $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    // Metode utama yang mengelola transaksi
    public function prosesReturKompleks(string $returId)
    {
        // 1. Mulai Transaksi
        $this->conn->beginTransaction();

        try {
            
            // --- Langkah 1: Panggil Stored Procedure (Demonstrasi Akses SP) ---
            // SP: sp_proses_retur hanya menampilkan pesan dan memulai/mengakhiri transaksi.
            // Kita akan menggunakan SP ini sebagai bagian dari UoW untuk memicu logika database.
            $stmt_sp = $this->conn->prepare("CALL sp_proses_retur(:retur_id)");
            $stmt_sp->execute(['retur_id' => $returId]);
            $stmt_sp->closeCursor(); // Penting untuk PDO/MySQL setelah memanggil SP
            
            // --- Langkah 2: Logika Tambahan di Aplikasi ---
            // (Disini bisa ditambahkan logika cek stok atau update laba)
            // Contoh: Mencari data retur untuk verifikasi
            $stmt_check = $this->conn->prepare("SELECT * FROM Retur WHERE id_retur = :id");
            $stmt_check->execute(['id' => $returId]);
            $returData = $stmt_check->fetch();

            if (!$returData) {
                // Jika data retur tidak ditemukan, paksa Rollback
                throw new Exception("Error: Data retur ID {$returId} tidak ditemukan di tabel Retur.");
            }

            // --- Langkah 3: Verifikasi Trigger (Opsional, tapi baik untuk UoW) ---
            // Karena trigger 'trg_after_retur_insert' sudah terpicu saat retur dimasukkan,
            // kita hanya memastikan tidak ada error yang membatalkan semua log.

            // 4. Jika semua langkah sukses: Commit!
            $this->conn->commit();
            return "Retur ID {$returId} berhasil diproses kompleks (COMMIT).";

        } catch (Exception $e) {
            // Jika terjadi error di langkah manapun: Rollback!
            $this->conn->rollBack();
            throw new Exception("Transaksi GAGAL (ROLLBACK). Detail: " . $e->getMessage());
        }
    }
}
?>