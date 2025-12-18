<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/AppConfig.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_PATH . '/login.php');
    exit;
}

$db = Database::getInstance();

/**
 * Ambil STOK TERAKHIR per barang
 * (1 barang = 1 baris)
 */
$entries = $db->fetchAll("
    SELECT
        idbarang,
        nama_barang,
        stok_saat_ini,
        terakhir_diupdate
    FROM v_stoksummary
    ORDER BY nama_barang
");

$title = 'Kartu Stok';
ob_start();
?>

<h1>Kartu Stok</h1>
<p>Menampilkan stok terakhir setiap barang (1 barang = 1 baris).</p>

<table class="table">
    <thead>
        <tr>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Stok Saat Ini</th>
            <th>Terakhir Update</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($entries)): ?>
            <tr>
                <td colspan="4" style="text-align:center;">Belum ada data stok</td>
            </tr>
        <?php else: ?>
            <?php foreach ($entries as $e): ?>
                <tr>
                    <td><?= (int)$e['idbarang'] ?></td>
                    <td><?= htmlspecialchars($e['nama_barang']) ?></td>
                    <td><?= (int)$e['stok_saat_ini'] ?></td>
                    <td><?= htmlspecialchars($e['terakhir_diupdate']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../views/template.php';
