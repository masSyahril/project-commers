<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Slider -->
<div class="banner_main">
    <div id="banner1" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#banner1" data-slide-to="0" class="active"></li>
            <li data-target="#banner1" data-slide-to="1"></li>
            <li data-target="#banner1" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="container">
                    <div class="carousel-caption">
                        <h1>Welcome to <strong class="color">Eflyer</strong></h1>
                        <p>The best place to shop online</p>
                        <a class="btn btn-primary" href="#">Shop Now</a>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="container">
                    <div class="carousel-caption">
                        <h1>Big <strong class="color">Sale</strong></h1>
                        <p>Up to 50% off on selected products</p>
                        <a class="btn btn-success" href="#">Explore Deals</a>
                    </div>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="container">
                    <div class="carousel-caption">
                        <h1>Latest <strong class="color">Collection</strong></h1>
                        <p>Check out the newest arrivals today</p>
                        <a class="btn btn-warning" href="#">View Collection</a>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#banner1" role="button" data-slide="prev">
            <i class="fa fa-angle-left"></i>
        </a>
        <a class="carousel-control-next" href="#banner1" role="button" data-slide="next">
            <i class="fa fa-angle-right"></i>
        </a>
    </div>
</div>

<!-- Products Section -->
<div class="products py-5 bg-light">
    <div class="container">
        <div class="titlepage text-center mb-4">
            <h2>Our <strong class="text-primary">Products</strong></h2>
            <p>Browse through our popular items</p>
        </div>
        <div class="row">
            <?php if (!empty($products)) : ?>
                <?php foreach ($products as $product) : ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <img class="card-img-top" 
                                 src="<?= base_url('uploads/' . $product['image']) ?>" 
                                 alt="<?= esc($product['name']) ?>" 
                                 style="height:200px; object-fit:cover;">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?= esc($product['name']) ?></h5>
                                <p class="card-text text-muted">$<?= esc($product['price']) ?></p>
                                <a class="btn btn-primary" href="<?= site_url('products/show/' . $product['id']) ?>">Buy Now</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-center">No products available right now.</p>
            <?php endif; ?>
        </div>
    </div>
</div>


<?= $this->endSection() ?>
