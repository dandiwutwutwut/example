<?php if (isset($posts) && count($posts) > 0) : ?>


    <div class="mt-5 mb-3 d-flex align-items-center">
        <img src="<?= base_url('assets/images/post/api.gif') ?>" alt="menyala" height="35px">
        <div class="fw-medium text-uppercase fs-5 ms-2">Info & News</div>
    </div>

    <div class="row row-cols-1 row-cols-lg-3 g-3 mb-5">
        <?php foreach ($posts as $post) : ?>
            <div class="col">
                <div class="card">
                    <a href="<?= site_url('news/') . $post['slug'] ?>" target="_blank" class="link-body-emphasis link-underline-opacity-0">
                        <img src="<?= base_url('assets/images/post/') . $post['image'] ?>" class="card-img-top image-news" alt="gambar 1">
                        <div class="card-body text-capitalize py-2">
                            <div class="fw-semibold">
                                <?= $post['title'] ?>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach ?>
    </div>

    <style>
        .image-news {
            transition: 0.3s;
        }

        .image-news:hover {
            filter: contrast(1.2) brightness(0.8);
        }
    </style>

<?php else : ?>
    <div class="my-5"></div>
<?php endif ?>