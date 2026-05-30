<div class="container content">
    <h2>Ringkasan Pembayaran</h2>
    <div class="card" style="border-top: 4px solid #2563eb;">
        <p><strong>Nomor Invoice:</strong> <?= $data['order']['order_id']; ?></p>
        <p><strong>Produk:</strong> <?= $data['order']['product_name']; ?></p>
        <p class="price">Total: Rp <?= number_format($data['order']['price'], 0, ',', '.'); ?></p>

        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
            *Klik tombol di bawah untuk membuka halaman gerbang pembayaran resmi Xendit (Simulasi QRIS/Virtual Account).
        </p>

        <a href="<?= $data['order']['checkout_url']; ?>" class="btn-buy" style="display: block; text-align: center; text-decoration: none;">
            Bayar Sekarang via Xendit
        </a>
    </div>
</div>