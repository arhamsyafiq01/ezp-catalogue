<h2><?php echo $title; ?></h2>
<hr>

<!-- View Toggle Buttons -->
<div class="d-flex justify-content-end mb-3">
    <button id="gridView" class="btn btn-outline-primary btn-sm me-2"><i class="bi bi-grid-3x3-gap-fill"></i> Grid</button>
    <button id="listView" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list-ul"></i> List</button>
</div>

<div class="row" id="productContainer">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <p>No products available yet.</p>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 product-card">
                <div class="card h-100 shadow-sm">
                    <img class="card-img-top product-image" src="<?php echo base_url('uploads/' . $product['image']); ?>" alt="<?php echo $product['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <a href="<?php echo base_url('products/view/' . $product['id']); ?>" class="text-decoration-none text-dark">
                                <?php echo $product['name']; ?>
                            </a>
                        </h5>
                        <h6 class="text-success mb-2">RM <?php echo number_format($product['price'], 2); ?></h6>
                        <p class="card-text"><?php echo word_limiter(strip_tags($product['description']), 15); ?></p>
                    </div>
                    <div class="card-footer bg-white border-0 text-end">
                        <a href="<?php echo base_url('products/view/' . $product['id']); ?>" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Bootstrap Icons (for grid/list icons) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Toggle Script -->
<script>
    document.getElementById('gridView').addEventListener('click', function() {
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            card.classList.remove('col-12');
            card.classList.add('col-lg-4', 'col-md-6');
            card.querySelector('.card').classList.remove('flex-row');
        });
    });

    document.getElementById('listView').addEventListener('click', function() {
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            card.classList.remove('col-lg-4', 'col-md-6');
            card.classList.add('col-12');
            card.querySelector('.card').classList.add('flex-row');
        });
    });
</script>

<!-- Optional styling for list view -->
<style>
    .card.flex-row img {
        width: 150px;
        height: auto;
        object-fit: cover;
    }
</style>