<?= $this->extend('Layouts/DashLayout') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-12 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-center mb-3">
                    <img src="<?= base_url('assets/images/post/' . $post['image']) ?>" class="img-fluid" alt="<?= $post['title'] ?>">
                </div>

                <?php if (session('username') && getUser('role') === 'admin') : ?>
                    <div class="text-center mb-2">
                        <a href="<?= site_url('admin/posts/edit/' . $post['id']) ?>" class="link-secondary link-offset-2 link-underline link-underline-opacity-0"><i class="bi bi-pencil"></i> Edit</a>
                    </div>
                <?php endif; ?>
                <h2 class="fs-2 fw-bold text-capitalize text-center pt-2 pb-3"><?= $post['title'] ?></h2>
                <div class="mt-3">
                    <?= $post['content'] ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>