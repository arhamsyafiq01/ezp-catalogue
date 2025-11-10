<h2><?php echo $title; ?></h2>
<hr>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

<?php echo form_open_multipart('admin/edit_product/' . $product['id']); ?>
<div class="form-group">
    <label for="name">Product Name</label>
    <input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name', $product['name']); ?>" required>
</div>
<div class="form-group">
    <label for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="5" required><?php echo set_value('description', $product['description']); ?></textarea>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
</script>

<div class="form-group">
    <label for="price">Price (RM)</label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text">RM</span>
        </div>
        <input type="number" step="0.01" class="form-control" id="price" name="price"
            value="<?php echo set_value('price', $product['price']); ?>" required>
    </div>
</div>
<div class="form-group">
    <label>Current Image</label><br>
    <img src="<?php echo base_url('uploads/' . $product['image']); ?>" alt="<?php echo $product['name']; ?>" width="150" class="img-thumbnail mb-2">
    <input type="file" class="form-control-file" id="product_image" name="product_image">
    <small class="form-text text-muted">Leave blank to keep current image. Max size: 2MB. Allowed types: gif, jpg, png, jpeg.</small>
</div>
<button type="submit" class="btn btn-primary">Update Product</button>
<a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-secondary">Cancel</a>
<?php echo form_close(); ?>