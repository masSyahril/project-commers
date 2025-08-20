<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid md:grid-cols-2 gap-10 items-start">
        <!-- Product Image -->
        <div class="flex justify-center">
            <?php 
                $imagePath = FCPATH . 'uploads/' . $product['image'];
            ?>
            <img 
                src="<?= file_exists($imagePath) ? base_url('uploads/' . $product['image']) : base_url('images/default.png') ?>" 
                alt="<?= esc($product['name']) ?>" 
                class="rounded-2xl shadow-lg w-full max-w-md object-cover"
            />
        </div>

        <!-- Product Info -->
        <div class="space-y-6">
            <h1 class="text-4xl font-extrabold text-gray-900"><?= esc($product['name']) ?></h1>
            <p class="text-2xl text-green-600 font-semibold">NT$ <?= number_format($product['price'], 0) ?></p>

            <?php if (!empty($product['size'])): ?>
            <div>
                <span class="text-gray-500 font-medium">Size:</span>
                <div class="flex gap-2 mt-2">
                    <?php foreach (explode(',', $product['size']) as $size): ?>
                        <button class="px-4 py-1 border border-gray-300 rounded hover:bg-green-600 hover:text-white transition"><?= esc($size) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <p class="text-gray-700"><?= esc($product['description']) ?></p>

            <div class="flex items-center gap-4 mt-4">
                <input type="number" min="1" value="1" class="w-20 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-400">
                <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition">Add to Cart</button>
            </div>
        </div>
    </div>

    <!-- You May Also Like -->
<div class="mt-16">
    <h2 class="text-xl font-bold mb-6 text-gray-800">You May Also Like</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
        <?php foreach ($relatedProducts as $related) : ?>
        <?php $relImg = FCPATH . 'uploads/' . $related['image']; ?>
        <div class="bg-white border rounded-lg shadow-sm p-3 hover:shadow-md transition text-center">
            <img src="<?= file_exists($relImg) ? base_url('uploads/' . $related['image']) : base_url('images/default.png') ?>" 
                 alt="<?= esc($related['name']) ?>" 
                 class="w-full h-32 object-cover rounded-md mb-2 mx-auto" />
            <h3 class="text-sm font-semibold text-gray-700 truncate"><?= esc($related['name']) ?></h3>
            <p class="text-green-600 text-sm font-medium mt-1">NT$ <?= number_format($related['price'], 0) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>


<?= $this->endSection() ?>
