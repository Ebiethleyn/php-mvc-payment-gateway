<div class="container content" style="text-align: center;">
    <div class="card">
        <?php if ($data['order']['status'] == 'SUCCESS') : ?>
            <h2 style="color: #10b981;">🎉 Pembayaran Berhasil!</h2>
            <p>Terima kasih, produk digital Anda sudah siap diakses.</p>
        <?php else : ?>
            <h2 style="color: #f59e0b;">⏳ Menunggu Pembayaran</h2>
            <p>Sistem kami belum menerima laporan pembayaran dari Xendit.</p>
            <p style="font-size: 14px; color: #64748b;">Silakan selesaikan pembayaran pada link invoice Anda terlebih dahulu.</p>
        <?php endif; ?>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;">
        <p><strong>Invoice ID:</strong> <?= $data['order']['order_id']; ?></p>
        <p><strong>Status Terkini:</strong> <span style="padding: 4px 8px; background: #f1f5f9; border-radius: 4px; font-weight: bold;"><?= $data['order']['status']; ?></span></p>

        <a href="http://localhost/CoreMVC-Xendit-Engine/" style="display: inline-block; margin-top: 20px; color: #2563eb; text-decoration: none; font-weight: bold;">
            &larr; Kembali ke Katalog Utama
        </a>
    </div>
</div>