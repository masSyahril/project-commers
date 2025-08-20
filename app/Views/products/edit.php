<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <h2 class="mb-4">Edit Product</h2>

    <form action="<?= base_url('/products/update/' . $product['id']) ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= esc($product['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= esc($product['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= esc($product['price']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image_file" class="form-control" accept="image/*">
            <?php if($product['image']): ?>
                <img src="<?= base_url('uploads/' . $product['image']) ?>" alt="<?= esc($product['name']) ?>" style="height:150px; margin-top:10px;">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

<?= $this->endSection() ?>
