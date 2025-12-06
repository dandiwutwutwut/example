<div>
    <style>
        .star-rating {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .star-fill {
            color: gold;
        }

        .img_product {
            height: 100px;
        }
    </style>
    <div class="row justify-content-center mb-3">
        <!-- form show hanya product tertentu -->
        <div class="col-lg-6">
            <select id="product" class="form-select-lg form-select">
                <option value="all">All</option>
                <?php foreach ($products as $product) : ?>
                    <option value="<?= $product['id'] ?>" <?= $params == $product['id'] ? 'selected' : '' ?>><?= $product['name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
    </div>
    <?php if ($reviews) : ?>
        <div class="row g-3">
            <?php foreach ($reviews as $review) : ?>
                <div class="col-lg-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="d-flex gap-4">
                                <div>
                                    <img class="img_product" src="<?= base_url('assets/images/product/' . $review['product_image']) ?>" alt="<?= $review['product_name'] ?>">
                                </div>
                                <div>
                                    <h6>
                                        <?= strlen($review['product_name']) > 20 ? substr($review['product_name'], 0, 20) . '...' : $review['product_name'] ?>
                                    </h6>
                                    <div class="star-rating">
                                        <!-- loop untuk memunculkan rating bintang -->
                                        <?php for ($i = 1; $i <= $review['rating']; $i++) : ?>
                                            <i class="bi bi-star-fill star-fill"></i>
                                        <?php endfor; ?>
                                        <?php for ($i = 1; $i <= 5 - $review['rating']; $i++) : ?>
                                            <i class="bi bi-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="fs-6 text-muted pt-2"><?= $review['review_text'] ?: 'Tidak ada komentar' ?></div>
                                    <div class="fw-bold text-capitalize"><?= $review['username'] ?: 'Someone' ?></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="row justify-content-center mb-3">
            <div class="col-lg-6">
                <img src="<?= base_url('assets/images/svg/undraw_relaxed-reading_wfkr.svg') ?>" class="img-fluid mt-5" alt="No Data">
                <div class="fw-bold fs-2 text-center mt-3">Belum ada ulasan</div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            $('#product').on('change', function() {
                var product = $(this).val();
                if (product == 'all') {
                    location.reload();
                } else {
                    // https://westore.test/page/reviews?product_id=13
                    $.ajax({
                        url: '<?= base_url('page/reviews') ?>',
                        method: 'get',
                        data: {
                            product_id: product
                        },
                        success: function(response) {
                            $('#app').html(response);
                        }
                    })
                }
            })

        })
    </script>
</div>