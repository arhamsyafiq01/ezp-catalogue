<div class="container my-5">
    <div class="row align-items-center">
        <!-- Product Image -->
        <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 text-center">
            <div style="width: 375px; height: 500px; margin: 0 auto; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <img
                    src="<?php echo base_url('uploads/' . $product['image']); ?>"
                    alt="<?php echo $product['name']; ?>"
                    style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6 col-md-12">
            <h1 class="fw-bold mb-3"><?php echo $product['name']; ?></h1>
            <h3 class="text-success mb-4">RM <?php echo number_format($product['price'], 2); ?></h3>
            <p style="text-align: justify;"><?php echo $product['description']; ?></p>
            <a href="<?php echo base_url(); ?>" class="btn btn-secondary mt-4 px-4">Back to Products</a>
        </div>
    </div>
</div>