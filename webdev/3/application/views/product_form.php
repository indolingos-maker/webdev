<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($product) ? 'Edit' : 'Tambah'; ?> Tambah Produk</title>

</head>
<body>

    <h2><?= isset($product) ? 'Edit' : 'Tambah'; ?> Master Product</h2>

    <?php if (!empty($error)): ?>
        <div class="form-error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Kode Produk</label>
            <input type="text" name="i_product" value="<?= isset($product) ? htmlspecialchars($product['i_product']) : ''; ?>" required <?= isset($product) ? 'readonly' : ''; ?>>
        </div>

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="e_product" value="<?= isset($product) ? htmlspecialchars($product['e_product']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="id_category" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id_category']; ?>" <?= (isset($product) && $product['id_category'] == $cat['id_category']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['e_category']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="v_price" value="<?= isset($product) ? $product['v_price'] : ''; ?>" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="n_stock" value="<?= isset($product) ? $product['n_stock'] : ''; ?>" min="0" step="1" required>
        </div>

        <button type="submit" class="btn-submit">Simpan</button>
        <a href="<?= site_url('product'); ?>" class="btn-cancel">Batal</a>
    </form>

</body>
</html>