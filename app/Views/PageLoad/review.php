<?= $this->extend('Layouts/DashLayout') ?>

<?= $this->section('style') ?>

<style>
    .star-rating {
        display: flex;
        gap: 20px;
        align-items: center;

    }

    .star {
        cursor: pointer;
        font-size: 2rem;
    }

    .star::hover {
        color: rgb(75, 108, 255);
    }

    .star-coloring {
        color: rgb(75, 108, 255);
    }
</style>

<?= $this->endSection() ?>


<?= $this->section('content') ?>


<div>
    <h4 class="my-4 text-center">Reviews | <?= $product['name'] ?></h4>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <?= form_open('review/' . $review['link']) ?>
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="star-rating">
                            <?php if ($review['rating'] == 0) : ?>
                                <input type="radio" name="rating" id="rating-1" value="1" class="d-none">
                                <label for="rating-1" class="star"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-2" value="2" class="d-none">
                                <label for="rating-2" class="star"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-3" value="3" class="d-none">
                                <label for="rating-3" class="star"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-4" value="4" class="d-none">
                                <label for="rating-4" class="star"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-5" value="5" class="d-none">
                                <label for="rating-5" class="star"><i class="bi bi-star-fill"></i></label>
                            <?php else : ?>

                                <input type="radio" name="rating" id="rating-1" value="1" class="d-none" <?php echo ($review['rating'] == 1) ? 'checked' : '' ?>>
                                <label for="rating-1" class="star <?php echo ($review['rating'] >= 1) ? 'star-coloring' : '' ?>"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-2" value="2" class="d-none" <?php echo ($review['rating'] == 2) ? 'checked' : '' ?>>
                                <label for="rating-2" class="star <?php echo ($review['rating'] >= 2) ? 'star-coloring' : '' ?>"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-3" value="3" class="d-none" <?php echo ($review['rating'] == 3) ? 'checked' : '' ?>>
                                <label for="rating-3" class="star <?php echo ($review['rating'] >= 3) ? 'star-coloring' : '' ?>"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-4" value="4" class="d-none" <?php echo ($review['rating'] == 4) ? 'checked' : '' ?>>
                                <label for="rating-4" class="star <?php echo ($review['rating'] >= 4) ? 'star-coloring' : '' ?>"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" id="rating-5" value="5" class="d-none" <?php echo ($review['rating'] == 5) ? 'checked' : '' ?>>
                                <label for="rating-5" class="star <?php echo ($review['rating'] >= 5) ? 'star-coloring' : '' ?>"><i class="bi bi-star-fill"></i></label>

                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="review" class="form-label">Review</label>
                        <textarea class="form-control" name="review_text" id="review" rows="3" placeholder="Masukkan Review..."
                            <?php if ($review['rating'] != 0) : ?> disabled <?php endif; ?>><?= $review['review_text'] ?></textarea>
                    </div>
                    <div class="mb-3" id="name_section">
                        <!-- username -->
                        <label for="username" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Custom username" value="<?= $review['username'] ?: '*****' ?>" required <?php if ($review['rating'] != 0) : ?> disabled <?php endif; ?>>
                        <?php if (validation_show_error('username')) : ?>
                            <div class="invalid-feedback">
                                <?= validation_show_error('username') ?>
                            </div>
                        <?php endif ?>
                    </div>
                    <?php if ($review['rating'] != 0) : ?>
                        <div class="alert alert-info py-2 px-3">
                            <small>Anda sudah mengirimkan review</small>
                        </div>
                    <?php else : ?>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="hide_name" name="hide_name">
                            <label class="form-check-label" for="hide_name">Sembunyikan Nama</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">Kirim Review</button>
                    <?php endif; ?>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>


<?= $this->section('script') ?>

<script>
    document.querySelectorAll('.star-rating .star').forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.previousElementSibling.value;
            setNotify('You rated: ' + rating);
        });
    });

    // jquery, ketika stars di hover, start sebelumnya akan berwarna kuning
    $(document).ready(function() {
        $('.star-rating .star').hover(function() {
            $(this).addClass('star-coloring');
            $(this).prevAll().addClass('star-coloring');
            $(this).nextAll().removeClass('star-coloring');
        });
    });
    // hidename
    $('#hide_name').on('change', function() {
        if ($(this).prop('checked')) {
            $('#name_section').slideUp(200);
        } else {
            $('#name_section').slideDown(200);
        }
    });
</script>

<?= $this->endSection() ?>