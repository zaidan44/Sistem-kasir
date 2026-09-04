<?php
// Panggil File Koneksi Database
require_once 'koneksi.php';

// Ambil daftar barang dari database
$query_barang = mysqli_query($koneksi, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir N Beverages</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #0284c7 50%, #0d9488 100%);
            background-attachment: fixed;
            color: #1e293b;
            padding: 30px 15px;
            min-height: 100vh;
        }

        .main-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .header-title {
            text-align: center;
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 16px 24px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .card-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        .form-group input, 
        .form-group textarea {
            padding: 12px 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            color: #0f172a;
        }

        .form-group input:focus, 
        .form-group textarea:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
        }

        .pos-grid {
            display: grid;
            grid-template-columns: 1.6fr 1.1fr;
            gap: 24px;
        }

        @media (max-width: 850px) {
            .pos-grid { grid-template-columns: 1fr; }
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
        }

        .product-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            padding: 14px;
            text-align: center;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px -5px rgba(2, 132, 199, 0.2);
            border-color: #38bdf8;
        }

        .product-img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            border-radius: 12px;
            background-color: #f1f5f9;
            margin-bottom: 12px;
        }

        .product-name { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .product-price { font-size: 15px; font-weight: 800; color: #0284c7; }
        .product-stock { font-size: 12px; color: #64748b; margin-bottom: 12px; font-weight: 500; }

        .btn-add {
            width: 100%;
            background: linear-gradient(135deg, #0284c7 0%, #0d9488 100%);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.25);
        }

        .btn-add:hover {
            opacity: 0.95;
            box-shadow: 0 6px 15px rgba(2, 132, 199, 0.35);
        }

        .btn-add:disabled {
            background: #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
        }

        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 240px;
            overflow-y: auto;
            margin-bottom: 16px;
            padding-right: 4px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .cart-controls { display: flex; align-items: center; gap: 8px; }
        .btn-qty-mini { 
            width: 26px; 
            height: 26px; 
            border: 1px solid #cbd5e1; 
            background: #fff; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: bold;
            color: #334155;
        }

        .btn-qty-mini:hover {
            background: #0284c7;
            color: white;
            border-color: #0284c7;
        }

        .cart-empty { text-align: center; color: #94a3b8; font-size: 13px; padding: 30px 0; font-weight: 500; }

        .cart-footer {
            border-top: 2px dashed #cbd5e1;
            padding-top: 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .cart-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .cart-row input {
            width: 140px;
            padding: 8px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            text-align: right;
            font-weight: 800;
            font-size: 15px;
            color: #0f172a;
            outline: none;
        }

        .cart-row input:focus {
            border-color: #0284c7;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 6px;
            box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
            letter-spacing: 0.5px;
        }

        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-submit:disabled {
            background: #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <div class="header-title">🫖 POS Kasir N Beverages</div>

    <form method="POST" action="cetak_struk.php" target="_blank" id="formKasir" onsubmit="handleFormSubmit()">
        <input type="hidden" name="cart_data" id="cartDataInput">

        <!-- DATA TRANSAKSI & PELANGGAN -->
        <div class="card">
            <div class="card-title">📋 Data Transaksi & Pelanggan</div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="nama_kasir">Nama Kasir: </label>
                    <input type="text" id="nama_kasir" name="nama_kasir" value="<?= !empty($_POST['nama_kasir']) ? htmlspecialchars($_POST['nama_kasir']) : 'Kasir'; ?>" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Pelanggan:   </label>
                    <input type="text" id="nama" name="nama" value="<?= !empty($_POST['nama']) ? htmlspecialchars($_POST['nama']) : 'Customer'; ?>" required>
                </div>
                <div class="form-group">
                    <label for="no_hp">Nomor Telepon / WhatsApp:    </label>
                    <input type="text" id="no_hp" name="no_hp" value="<?= !empty($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : '-'; ?>">
                </div>
                <div class="form-group full-width">
                    <label for="alamat">Alamat Pengiriman:  </label>
                    <textarea id="alamat" name="alamat" rows="2"><?= !empty($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : '-'; ?></textarea>
                </div>
            </div>
        </div>

        <!-- POS GRID -->
        <div class="pos-grid" style="margin-top: 24px;">
            
            <!-- KATALOG -->
            <div class="card">
                <div class="card-title">🧋 Pilihan Menu N Beverages</div>
                <div class="product-grid">
                    <?php 
                    $barang_list = [];
                    while ($row = mysqli_fetch_assoc($query_barang)) : 
                        $barang_list[$row['id_barang']] = $row;
                    ?>
                        <div class="product-card">
                            <div>
                                <img src="img/<?= htmlspecialchars($row['gambar']); ?>" 
                                     alt="<?= htmlspecialchars($row['nama_barang']); ?>" 
                                     class="product-img"
                                     onerror="this.src='https://via.placeholder.com/150?text=N+Beverages';">
                                <div class="product-name"><?= htmlspecialchars($row['nama_barang']); ?></div>
                                <div class="product-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                                <div class="product-stock">Sisa Stok: <b id="stok-display-<?= $row['id_barang']; ?>"><?= $row['stok']; ?></b></div>
                            </div>
                            <button type="button" 
                                    class="btn-add" 
                                    id="btn-add-<?= $row['id_barang']; ?>"
                                    onclick="addToCart(<?= $row['id_barang']; ?>)"
                                    <?= ($row['stok'] <= 0) ? 'disabled' : ''; ?>>
                                <?= ($row['stok'] <= 0) ? 'Habis' : '+ Tambah'; ?>
                            </button>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- KERANJANG BELANJA -->
            <div class="card" style="height: fit-content;">
                <div class="card-title">🛒 Keranjang Belanja</div>
                
                <div class="cart-list" id="cartList">
                    <div class="cart-empty" id="cartEmpty">Belum ada varian minuman yang dipilih</div>
                </div>

                <div class="cart-footer">
                    <div class="cart-row" style="font-size: 16px;">
                        <span style="font-weight: 700;">Total Bayar:</span>
                        <span style="color: #0284c7; font-weight: 800; font-size: 18px;" id="totalDisplay">Rp 0</span>
                    </div>

                    <!-- INPUT UANG PELANGGAN & KEMBALIAN -->
                    <div class="cart-row">
                        <label for="bayar_input">Uang Pelanggan:</label>
                        <input type="number" id="bayar_input" name="bayar_input" placeholder="0" min="0" oninput="calculateChange()">
                    </div>

                    <div class="cart-row">
                        <span>Kembalian:</span>
                        <span id="kembalianDisplay" style="color: #ef4444; font-weight: 800; font-size: 16px;">Rp 0</span>
                    </div>

                    <button type="submit" name="proses_pesan" class="btn-submit" id="btnProses" disabled>
                        Pesan & Cetak Struk
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    const databaseBarang = <?= json_encode($barang_list); ?>;
    let cart = {};
    let currentGrandTotal = 0;

    function addToCart(id) {
        let barang = databaseBarang[id];

        if (!cart[id]) {
            cart[id] = {
                id: barang.id_barang,
                nama: barang.nama_barang,
                harga: parseFloat(barang.harga),
                stokMax: parseInt(barang.stok),
                qty: 1
            };
        } else {
            if (cart[id].qty < cart[id].stokMax) {
                cart[id].qty++;
            } else {
                alert("Stok batas maksimal tercapai!");
                return;
            }
        }
        renderCart();
    }

    function changeQty(id, delta) {
        if (cart[id]) {
            cart[id].qty += delta;
            if (cart[id].qty <= 0) {
                delete cart[id];
            } else if (cart[id].qty > cart[id].stokMax) {
                cart[id].qty = cart[id].stokMax;
                alert("Jumlah melebihi stok yang tersedia!");
            }
        }
        renderCart();
    }

    function renderCart() {
        const cartList = document.getElementById('cartList');
        const totalDisplay = document.getElementById('totalDisplay');
        const cartDataInput = document.getElementById('cartDataInput');

        cartList.innerHTML = '';
        currentGrandTotal = 0;
        let cartArray = [];
        let itemCount = 0;

        for (let id in cart) {
            let item = cart[id];
            let subtotal = item.qty * item.harga;
            currentGrandTotal += subtotal;
            itemCount++;

            cartArray.push(item);

            let sisaStok = item.stokMax - item.qty;
            document.getElementById(`stok-display-${id}`).innerText = sisaStok;

            cartList.innerHTML += `
                <div class="cart-item">
                    <div>
                        <div style="font-size:13px; font-weight:700; color:#0f172a;">${item.nama}</div>
                        <div style="font-size:12px; color:#0284c7; font-weight:700;">Rp ${subtotal.toLocaleString('id-ID')}</div>
                    </div>
                    <div class="cart-controls">
                        <button type="button" class="btn-qty-mini" onclick="changeQty(${id}, -1)">-</button>
                        <span style="font-size:13px; font-weight:bold; width:18px; text-align:center;">${item.qty}</span>
                        <button type="button" class="btn-qty-mini" onclick="changeQty(${id}, 1)">+</button>
                    </div>
                </div>
            `;
        }

        for (let id in databaseBarang) {
            if (!cart[id]) {
                document.getElementById(`stok-display-${id}`).innerText = databaseBarang[id].stok;
            }
        }

        if (itemCount === 0) {
            cartList.innerHTML = '<div class="cart-empty">Belum ada varian minuman yang dipilih</div>';
        }

        totalDisplay.innerText = 'Rp ' + currentGrandTotal.toLocaleString('id-ID');
        cartDataInput.value = JSON.stringify(cartArray);
        
        calculateChange();
    }

    function calculateChange() {
        const bayarInput = document.getElementById('bayar_input');
        const kembalianDisplay = document.getElementById('kembalianDisplay');
        const btnProses = document.getElementById('btnProses');

        let bayar = parseFloat(bayarInput.value) || 0;
        let kembalian = bayar - currentGrandTotal;

        if (currentGrandTotal > 0 && bayar >= currentGrandTotal) {
            kembalianDisplay.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
            kembalianDisplay.style.color = '#10b981';
            btnProses.disabled = false;
        } else {
            kembalianDisplay.innerText = 'Uang kurang';
            kembalianDisplay.style.color = '#ef4444';
            btnProses.disabled = true;
        }
    }

    function handleFormSubmit() {
        setTimeout(function() {
            window.location.reload();
        }, 800);
    }
</script>

</body>
</html>