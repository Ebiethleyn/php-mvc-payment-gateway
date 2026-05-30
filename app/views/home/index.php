<div class="container content">
    <h2>Katalog Produk</h2>
    <div class="card">
        <h3><?= $data['produk']['nama']; ?></h3>
        <p class="price">Rp <?= number_format($data['produk']['harga'], 0, ',', '.'); ?></p>
        <p><?= $data['produk']['deskripsi']; ?></p>

        <form action="http://localhost/CoreMVC-Xendit-Engine/order/checkout" method="POST">
            <input type="hidden" name="product_id" value="<?= $data['produk']['id']; ?>">
            <input type="hidden" name="product_name" value="<?= $data['produk']['nama']; ?>">
            <input type="hidden" name="price" value="<?= $data['produk']['harga']; ?>">
            <button type="submit" class="btn-buy">Beli Sekarang</button>
        </form>
    </div>
</div>