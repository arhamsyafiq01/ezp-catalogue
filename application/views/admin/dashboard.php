<h2 class="text-center"><?php echo $title; ?></h2>
<p class="text-center">Welcome, <?php echo $this->session->userdata('username'); ?>!</p>
<hr>

<?php if ($this->session->flashdata('success')): ?>
    <div id="flash-message" class="alert alert-success text-center" role="alert">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div id="flash-message" class="alert alert-danger text-center" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="mb-3">
    <a href="<?php echo base_url('admin/add_product'); ?>" class="btn btn-success">Add New Product</a>
</div>

<table class="table table-bordered table-striped text-center align-middle">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 10%;">Image</th>
            <th style="width: 25%;">Name</th>
            <th style="width: 35%;">Description</th>
            <th style="width: 10%;">Price (RM)</th>
            <th style="width: 15%;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1;
        foreach ($products as $product): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <img src="<?php echo base_url('uploads/' . $product['image']); ?>"
                        alt="<?php echo $product['name']; ?>"
                        width="100" class="img-thumbnail">
                </td>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo word_limiter(strip_tags($product['description']), 5); ?></td>
                <td class="text-end">RM<?php echo number_format($product['price'], 2); ?></td>
                <td>
                    <a href="<?php echo base_url('admin/edit_product/' . $product['id']); ?>" class="btn btn-info btn-sm">Edit</a>
                    <a href="<?php echo base_url('admin/delete_product/' . $product['id']); ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const flashMessage = document.getElementById("flash-message");
        if (flashMessage) {
            setTimeout(() => {
                flashMessage.style.transition = "opacity 1s ease";
                flashMessage.style.opacity = "0";
                setTimeout(() => flashMessage.remove(), 1000);
            }, 3000);
        }
    });
</script>