<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <h2 class="mb-4">Our Products</h2>

    <div class="row">
        <?php if (!empty($products)) : ?>
            <?php foreach ($products as $product) : ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <?php 
                            $imagePath = FCPATH . 'uploads/' . $product['image'];
                        ?>
                        <img class="card-img-top" 
                             src="<?= file_exists($imagePath) ? base_url('uploads/' . $product['image']) : base_url('images/default.png') ?>" 
                             alt="<?= esc($product['name']) ?>" 
                             style="height:200px; object-fit:cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= esc($product['name']) ?></h5>
                            <p class="card-text text-muted">$<?= esc($product['price']) ?></p>
                            
                            <!-- Buy Now button -->
                            <a class="btn btn-primary" href="<?= site_url('products/show/' . $product['id']) ?>">Buy Now</a>

                            <a class="btn btn-warning mt-2" href="<?= site_url('products/edit/' . $product['id']) ?>">Edit</a>
                            <!-- Edit button -->

                            <!-- Delete button -->
                            <a class="btn btn-danger mt-2" href="<?= site_url('products/delete/' . $product['id']) ?>" 
                               onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="text-center">No products available right now.</p>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
