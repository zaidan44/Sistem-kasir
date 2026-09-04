<?php
require_once 'koneksi.php';

if (isset($_POST['proses_pesan'])) {
    // Pengecekan !empty untuk input form
    $nama_kasir = !empty($_POST['nama_kasir']) ? mysqli_real_escape_string($koneksi, $_POST['nama_kasir']) : 'Kasir Utama';
    $nama       = !empty($_POST['nama']) ? mysqli_real_escape_string($koneksi, $_POST['nama']) : 'Pelanggan Umum';
    $no_hp      = !empty($_POST['no_hp']) ? mysqli_real_escape_string($koneksi, $_POST['no_hp']) : '-';
    $alamat     = !empty($_POST['alamat']) ? mysqli_real_escape_string($koneksi, $_POST['alamat']) : '-';

    $bayar      = (float)$_POST['bayar_input'];
    $cart_json  = $_POST['cart_data'];

    $cart_items = json_decode($cart_json, true);

    if (!empty($cart_items)) {
        // A. SIMPAN DATA PELANGGAN KE TABEL `pelanggan`
        $query_pelanggan = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')";
        
        if (mysqli_query($koneksi, $query_pelanggan)) {
            $id_pelanggan_baru = mysqli_insert_id($koneksi);
            $waktu_transaksi   = date('Y-m-d H:i:s');
            $detail_items      = [];
            $grand_total       = 0;

            // B. SIMPAN DETAIL PESANAN KE TABEL `transaksi` (Termasuk nama_kasir)
            foreach ($cart_items as $item) {
                $id_barang = (int)$item['id'];
                $jumlah    = (int)$item['qty'];
                $harga     = (float)$item['harga'];
                $total     = $harga * $jumlah;
                $grand_total += $total;

                $query_transaksi = "INSERT INTO transaksi (id_pelanggan, nama_kasir, id_barang, jumlah, total, tanggal) 
                                    VALUES ('$id_pelanggan_baru', '$nama_kasir', '$id_barang', '$jumlah', '$total', '$waktu_transaksi')";
                mysqli_query($koneksi, $query_transaksi);

                // C. POTONG STOK BARANG
                mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = '$id_barang'");

                $detail_items[] = [
                    'nama'   => $item['nama'],
                    'jumlah' => $jumlah,
                    'harga'  => $harga,
                    'total'  => $total
                ];
            }

            $kembalian = $bayar - $grand_total;
        } else {
            echo "Gagal menyimpan data pelanggan: " . mysqli_error($koneksi);
            exit;
        }
    } else {
        echo "Keranjang kosong!";
        exit;
    }
} else {
    echo "Akses tidak valid!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran #<?= $id_pelanggan_baru; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Courier Prime', monospace; font-size: 12px; margin: 0; padding: 0; }
        body { background: #f3f4f6; display: flex; justify-content: center; padding: 20px; }
        .receipt-card { background: #fff; width: 300px; padding: 15px; border: 1px solid #ddd; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .text-center { text-align: center; }
        .header h2 { font-size: 15px; font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        .item-row { display: flex; justify-content: space-between; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; margin-top: 4px; }
        
        @media print {
            body { background: none; padding: 0; }
            .receipt-card { border: none; box-shadow: none; width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="receipt-card">
    <div class="header text-center">
        <h2>N BEVERAGES</h2>
        <p>Jl. Raya Nusantara No. 123</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="divider"></div>
    <p>No. Trx : #<?= $id_pelanggan_baru; ?></p>
    <p>Tgl    : <?= date('d/m/Y H:i', strtotime($waktu_transaksi)); ?></p>
    <p>Kasir  : <?= htmlspecialchars($nama_kasir); ?></p>
    <p>Plg    : <?= htmlspecialchars($nama); ?></p>
    <p>No HP  : <?= htmlspecialchars($no_hp); ?></p>
    <p>Alamat : <?= htmlspecialchars($alamat); ?></p>
    <div class="divider"></div>

    <?php foreach ($detail_items as $item) : ?>
        <div><?= htmlspecialchars($item['nama']); ?></div>
        <div class="item-row">
            <span><?= $item['jumlah']; ?> x <?= number_format($item['harga'], 0, ',', '.'); ?></span>
            <span>Rp <?= number_format($item['total'], 0, ',', '.'); ?></span>
        </div>
    <?php endforeach; ?>

    <div class="divider"></div>
    <div class="total-row">
        <span>TOTAL:</span>
        <span>Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
    </div>
    <div class="item-row">
        <span>Bayar:</span>
        <span>Rp <?= number_format($bayar, 0, ',', '.'); ?></span>
    </div>
    <div class="item-row">
        <span>Kembali:</span>
        <span>Rp <?= number_format($kembalian, 0, ',', '.'); ?></span>
    </div>

    <div class="divider"></div>
    <p class="text-center" style="font-size: 11px;">
        *** TERIMA KASIH ***<br>
        Selamat Menikmati!
    </p>
</div>

</body>
</html>