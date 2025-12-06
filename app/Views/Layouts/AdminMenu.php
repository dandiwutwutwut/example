<div class="row">
    <div class="col-lg-3 mb-3">
        <div class="list-group">
            <a href="<?= site_url('admin/product') ?>" class="list-group-item list-group-item-action">
                <i class="bi bi-cart-check"></i> Products <span class="badge bg-primary"><?= $total_product ?></span>
            </a>
            <a href="<?= site_url('admin/product/add') ?>" class="list-group-item list-group-item-action">
                <i class="bi bi-plus-circle-dotted"></i> Add new product
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="bi bi-cart-check"></i> Variants <span class="badge bg-primary"><?= $total_variant ?></span>
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="bi bi-plus-circle-dotted"></i> Add new variant
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <i class="bi bi-receipt"></i> Transactions
            </a>
        </div>
    </div>
</div>