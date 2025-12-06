<div class="row justify-content-center mt-5 pt-5 mb-5" style="min-height: 50vh ;">
    <div class="col-lg-6" style="z-index: 2;">
        <div class="fs-1 fw-bold">Kontak Admin</div>
        <span class="bg-white py-1 rounded">Punya pertanyaan? silahkan hubungi kami, melalui.</span>
        <div class="d-flex gap-2 mt-3">
            <a href="https://wa.me/<?= getStore('phone') ?: WA_PHONE ?>" target="_blank" class="btn btn-success">
                <i class="bi bi-whatsapp"></i> Whatsapp
            </a>
            <?php if (getStore('facebook')) : ?>
                <a href="https://fb.me/<?= getStore('facebook') ?: FB_UNAME ?>" target="_blank" class="btn btn-primary">
                    <i class="bi bi-facebook"></i> Facebook
                </a>
            <?php endif ?>
            <?php if (getStore('instagram')) : ?>
                <a href="https://ig.me/<?= getStore('instagram') ?: IG_UNAME ?>" target="_blank" class="btn btn-danger">
                    <i class="bi bi-instagram"></i> Instagram
                </a>
            <?php endif ?>
        </div>
    </div>
    <div class="col-lg-6 position-absolute">
        <img src="<?= base_url('assets/images/svg/loading.svg') ?>" alt="contact-svg" data-src="<?= base_url('assets/images/svg/undraw_my_password_re_ydq7.svg') ?>" class="w-50 ms-auto d-block lazy-load-image">
    </div>
</div>