<?php
// index.php (Admin Dashboard Dinamis, Kode Final dan Bebas Error)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// =================================================================
// 1. SETUP & REPOSITORY MAPPING
// =================================================================

$repositoryMap = [
    'Penjualan'     => 'PenjualanRepository',
    'Pembelian'     => 'PembelianRepository',
    'Produk'        => 'ProdukRepository',
    'Supplier'      => 'SupplierRepository',
    'Bahan'         => 'BahanRepository',
    'Warung'        => 'WarungRepository',
    'Retur'         => 'ReturRepository',
    'AlasanRetur'   => 'AlasanReturRepository',
];

$conn = null;
$log_message = '';
$selected_table = isset($_GET['table']) ? $_GET['table'] : 'Penjualan';
$search_id = isset($_GET['search_id']) ? trim($_GET['search_id']) : null;
$data = [];
$repository = null;
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'read';
$edit_id = isset($_GET['id']) ? trim($_GET['id']) : null;
$edit_data = null; 

// =================================================================
// 2. KONEKSI & LOGIKA UTAMA
// =================================================================

try {
    require_once 'config/db.php'; 
    $conn = DB::connect(); 
    
    if (isset($repositoryMap[$selected_table])) {
        $repoClass = $repositoryMap[$selected_table];
        $repoFile = 'src/' . $repoClass . '.php';

        if (file_exists($repoFile)) {
            require_once $repoFile;
            $repository = new $repoClass($conn);
            
            // --- Logika POST: UPDATE DATA ---
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['action']) && $_POST['action'] === 'update_data') {
                    
                    $pk_name = array_key_first($_POST); 
                    $pk_value = trim($_POST[$pk_name]); // PK dibersihkan
                    $success = false;

                    switch ($selected_table) {
                        case 'Penjualan':
                            $success = $repository->updateData(
                                $pk_value, 
                                $_POST['Tgl_penjualan'] ?? '', 
                                $_POST['id_produk'] ?? '', 
                                (int)($_POST['Jumlah'] ?? 0), 
                                $_POST['id_warung'] ?? ''
                            );
                            break;
                            
                        case 'Pembelian':
                            // FIX PENTING: Menggunakan (int)/(float) dan ?? untuk menjamin tipe data dan ketersediaan argumen
                            $success = $repository->updateData(
                                $pk_value, 
                                (int)($_POST['Jumlah'] ?? 0), 
                                (float)($_POST['Harga'] ?? 0.0), 
                                $_POST['id_supplier'] ?? '', 
                                $_POST['id_produk'] ?? ''
                            );
                            break;
                            
                        case 'Produk':
                            $success = $repository->updateData(
                                $pk_value, 
                                $_POST['Nama_Produk'] ?? '', 
                                $_POST['Keterangan'] ?? '', 
                                (float)($_POST['Harga_Jual'] ?? 0.0), 
                                $_POST['id_bahan'] ?? ''
                            );
                            break;
                        case 'Supplier':
                            $success = $repository->updateData($pk_value, $_POST['Nama_Supplier'] ?? '');
                            break;
                        case 'Bahan':
                            $success = $repository->updateData($pk_value, $_POST['Nama_Bahan'] ?? '');
                            break;
                        case 'Warung':
                            $success = $repository->updateData($pk_value, $_POST['Nama_Warung'] ?? '');
                            break;
                        case 'Retur':
                            $success = $repository->updateData(
                                $pk_value, 
                                $_POST['id_penjualan'] ?? '', 
                                $_POST['Tgl_retur'] ?? '', 
                                (int)($_POST['Jumlah_Retur'] ?? 0), 
                                $_POST['id_alasan'] ?? ''
                            );
                            break;
                        case 'AlasanRetur':
                            $success = $repository->updateData($pk_value, $_POST['Alasan_Retur'] ?? '');
                            break;
                    }

                    if ($success) {
                        $log_message = "<div class='log-container log-success'>UPDATE Sukses: Data {$selected_table} '{$pk_value}' berhasil diperbarui!</div>";
                    } else {
                        $log_message = "<div class='log-container log-error'>UPDATE Gagal: Terjadi kesalahan saat memperbarui data. Pastikan semua Foreign Key valid atau data yang dikirim tidak kosong.</div>";
                    }
                    header("Location: index.php?table={$selected_table}&log=" . urlencode(strip_tags($log_message)));
                    exit();
                }
            }
            
            // --- Logika GET: DELETE DATA ---
            if ($mode == 'delete' && $edit_id) {
                $delete_id = trim($edit_id);
                $success = method_exists($repository, 'deleteData') ? $repository->deleteData($delete_id) : false;
                
                if ($success) {
                    $log_message = "<div class='log-container log-success'>DELETE Sukses: Data {$selected_table} '{$delete_id}' berhasil dihapus!</div>";
                } else {
                    $log_message = "<div class='log-container log-error'>DELETE Gagal: Data {$selected_table} '{$delete_id}' tidak dapat dihapus. (Kemungkinan: digunakan sebagai Foreign Key di tabel lain)</div>";
                }
                header("Location: index.php?table={$selected_table}&log=" . urlencode(strip_tags($log_message)));
                exit();
            }
            
            // --- Logika GET: FORM EDIT DATA ---
            if ($mode == 'edit' && $edit_id && method_exists($repository, 'getById')) {
                $cleaned_edit_id = trim($edit_id);
                $edit_data = $repository->getById($cleaned_edit_id);
                if (!$edit_data) {
                    $log_message = "<div class='log-container log-error'>Error: Data dengan ID '{$edit_id}' tidak ditemukan.</div>";
                    $mode = 'read'; 
                }
            }
            
            // --- Logika READ DATA (Untuk Tampilan Tabel) ---
            if ($mode == 'read') {
                if (isset($_GET['log'])) {
                     $log_message = "<div class='log-container log-temp'>" . htmlspecialchars($_GET['log']) . "</div>";
                }
                
                if ($search_id && method_exists($repository, 'getById')) {
                    $cleaned_search_id = trim($search_id);
                    $result = $repository->getById($cleaned_search_id);
                    if ($result) {
                        $data[] = $result; 
                    } else {
                        $log_message .= "<div class='log-container log-error'>ID '{$search_id}' tidak ditemukan.</div>";
                    }
                } else if (method_exists($repository, 'getAll')) {
                    $data = $repository->getAll();
                }
            }
            
        } else {
            $log_message .= "<div class='log-container log-error'>Error: File Repository '{$repoFile}' tidak ditemukan!</div>";
        }
    } else {
        $log_message .= "<div class='log-container log-error'>Tabel '{$selected_table}' tidak valid atau belum dipetakan.</div>";
    }

} catch (Exception $e) {
    $log_message .= "<div class='log-container log-error'>KONEKSI GAGAL: " . $e->getMessage() . "</div>";
}

// =================================================================
// 3. FUNGSI UTILITY (Untuk Form Rendering)
// =================================================================

function get_input_type($key) {
    if (strpos(strtolower($key), 'tgl') !== false) return 'date';
    if (strpos(strtolower($key), 'jumlah') !== false || strpos(strtolower($key), 'harga') !== false) return 'number';
    return 'text';
}

function is_editable($table, $key) {
    $non_editable_keys = [
        'Penjualan' => ['id_penjualan'],
        'Pembelian' => ['id_pembelian'],
        'Produk' => ['id_produk'],
        'Supplier' => ['id_supplier'],
        'Bahan' => ['id_bahan'],
        'Warung' => ['id_warung'],
        'Retur' => ['id_retur'],
        'AlasanRetur' => ['id_alasan'],
    ];

    if (in_array($key, $non_editable_keys[$table] ?? [])) {
        return false;
    }
    return true;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DAL Admin - <?php echo $selected_table; ?></title>
    
    <style>
        /* [Kode CSS Lengkap dan Bebas Error] */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; color: #343a40; line-height: 1.6; }
        .container { width: 90%; max-width: 1200px; margin: 20px auto; padding: 20px; background-color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); border-radius: 8px; }
        .header-brand { text-align: center; margin-bottom: 30px; padding: 20px 0; background-color: #007bff; color: white; border-radius: 8px 8px 0 0; margin: -20px -20px 30px -20px; }
        .header-brand h1 { color: white; border-bottom: none; font-size: 2.5em; font-weight: 700; margin-bottom: 5px; }
        .main-menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; margin-bottom: 40px; padding: 20px; background-color: #e9ecef; border-radius: 8px; }
        .menu-tile { display: block; text-decoration: none; padding: 12px 8px; background-color: #ffffff; color: #343a40; border: 1px solid #ced4da; border-radius: 6px; text-align: center; font-weight: 600; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); transition: transform 0.2s, box-shadow 0.2s, background-color 0.2s; font-size: 0.9em; }
        .menu-tile:hover { background-color: #f1f8ff; transform: translateY(-3px); box-shadow: 0 6px 10px rgba(0, 123, 255, 0.2); }
        .menu-tile.active { background-color: #d1ecf1; border-color: #bee5eb; }

        h2 { color: #495057; margin-top: 30px; padding-bottom: 5px; border-bottom: 1px solid #dee2e6; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 0.9em; }
        th, td { border: 1px solid #dee2e6; padding: 10px 12px; text-align: left; }
        th { background-color: #007bff; color: white; font-weight: 600; }
        
        .log-container { padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; }
        .log-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .log-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6fb; }
        .log-temp { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }

        .search-form { display: flex; gap: 10px; margin-bottom: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; align-items: center; }
        .search-form input[type="text"] { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; flex-grow: 1; max-width: 250px; }
        .search-form button { padding: 10px 15px; background-color: #17a2b8; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; }
        .btn-add { display: inline-block; padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; font-weight: 600; }
        .btn-edit { color: #007bff; text-decoration: none; }
        .btn-delete { color: #dc3545; text-decoration: none; }
        .action-cell a { margin-right: 5px; white-space: nowrap; }
        
        .edit-form-container { background: #fff3cd; border: 1px solid #ffeeba; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        .edit-form-container h3 { color: #856404; border-bottom: 1px solid #ffeeba; padding-bottom: 10px; margin-top: 0; }
        .edit-form-container form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; padding: 0; border: none; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-weight: bold; margin-bottom: 5px; color: #856404; }
        .edit-form-container input:not([type="hidden"]) { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; width: 100%; box-sizing: border-box; }
        .form-actions { grid-column: 1 / -1; display: flex; gap: 10px; margin-top: 10px; }
        .form-actions button, .form-actions a { padding: 10px 20px; border-radius: 4px; text-align: center; font-weight: bold; text-decoration: none; }
        .form-actions button[type="submit"] { background-color: #ffc107; color: black; border: none; }
        .form-actions a { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-brand">
            <h1>Warung Mas Amba</h1>
            <p>Dashboard Administrasi Data</p>
        </div>

        <div class="main-menu-grid">
            <?php foreach (array_keys($repositoryMap) as $table_name): ?>
                <a href="?table=<?php echo $table_name; ?>" class="menu-tile <?php echo ($selected_table == $table_name) ? 'active' : ''; ?>">
                    Kelola <?php echo $table_name; ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <h2>[LOG & STATUS]</h2>
        <?php echo $log_message; ?>

        
        <h2 id="main-content">Data Tabel: <?php echo $selected_table; ?></h2>

        <?php if ($mode == 'edit' && $edit_data): 
            $pk_name = array_key_first($edit_data); 
        ?>
            <div class="edit-form-container">
                <h3>🛠️ Edit Data <?php echo $selected_table; ?> - ID: **<?php echo $edit_data[$pk_name]; ?>**</h3>
                <form method="POST" action="index.php?table=<?php echo $selected_table; ?>">
                    <input type="hidden" name="action" value="update_data">
                    <input type="hidden" name="<?php echo $pk_name; ?>" value="<?php echo $edit_data[$pk_name]; ?>">
                    
                    <?php 
                    foreach ($edit_data as $key => $value) {
                        if (!is_editable($selected_table, $key)) {
                            echo "<div class='form-group'>";
                            echo "<label>" . htmlspecialchars(str_replace('_', ' ', $key)) . "</label>";
                            echo "<input type='text' value='{$value}' disabled title='Primary Key tidak dapat diubah.'>";
                            echo "</div>";
                        } else {
                            $input_type = get_input_type($key);
                            echo "<div class='form-group'>";
                            echo "<label for='{$key}'>" . htmlspecialchars(str_replace('_', ' ', $key)) . "</label>";
                            echo "<input type='{$input_type}' id='{$key}' name='{$key}' value='" . htmlspecialchars($value) . "' required>";
                            echo "</div>";
                        }
                    }
                    ?>
                    
                    <div class="form-actions">
                        <button type="submit">Simpan Perubahan</button>
                        <a href="?table=<?php echo $selected_table; ?>">Batal</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($mode == 'read'): ?>
            <form method="GET" action="index.php" class="search-form">
                <input type="hidden" name="table" value="<?php echo $selected_table; ?>">
                <label for="search_id">Cari Data (PK):</label>
                <input type="text" id="search_id" name="search_id" placeholder="Masukkan ID dari <?php echo $selected_table; ?>" value="<?php echo htmlspecialchars($search_id ?? ''); ?>">
                <button type="submit">Cari</button>
                <a href="?table=<?php echo $selected_table; ?>&mode=add" class="btn-add">Tambah Data Baru</a>
                <?php if ($search_id): ?>
                    <a href="?table=<?php echo $selected_table; ?>" class="btn-add" style="background-color: #6c757d;">Reset Pencarian</a>
                <?php endif; ?>
            </form>

            <table>
                <tbody>
                    <?php 
                        $pk_name = ''; 
                        
                        if (!empty($data)) {
                            $headers = array_keys($data[0]);
                            $pk_name = $headers[0]; 
                            
                            echo "<tr>";
                            foreach ($headers as $header) {
                                echo "<th>" . htmlspecialchars($header) . "</th>";
                            }
                            echo "<th>Aksi</th></tr>"; 

                            foreach ($data as $row) {
                                echo "<tr>";
                                $pk_value = $row[$pk_name];
                                foreach ($row as $value) {
                                    echo "<td>" . htmlspecialchars($value) . "</td>";
                                }
                                
                                echo "<td class='action-cell'>";
                                echo "<a href='?table={$selected_table}&mode=edit&id={$pk_value}' class='btn-edit'>Edit</a>";
                                echo " | <a href='?table={$selected_table}&mode=delete&id={$pk_value}' class='btn-delete' onclick=\"return confirm('Apakah Anda yakin ingin menghapus ID: {$pk_value} dari tabel {$selected_table}?');\">Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='10'>Tidak ada data ditemukan di tabel {$selected_table}.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
</body>
</html>