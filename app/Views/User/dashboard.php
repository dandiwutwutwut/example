<?= $this->extend('Layouts/DashLayout') ?>

<?= $this->section('content') ?>
<?= $this->include('Layouts/AlertMessage') ?>

<div class="row">
    <h5><?= $title ?></h5>
</div>

<?= $this->endSection() ?>