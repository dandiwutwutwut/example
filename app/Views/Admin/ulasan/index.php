<?= $this->extend('Layouts/DashLayout') ?>

<?= $this->section('content') ?>

<div class="row mt-3">
    <div class="col-lg-12 mb-3">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php else : ?>
            <?= $this->include('Layouts/AlertMessage') ?>
        <?php endif ?>
        <div class="card">
            <div class="p-3 d-flex justify-content-between border-bottom">
                <div class="fs-5 fw-semibold">Ulasan Produk</div>
                <div>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#LinkModal">
                        <i class="bi bi-plus-circle"></i> Link Baru
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive-xl">
                    <table class="table table-bordered" id="reviewTable">
                        <thead>
                            <tr class="text-capitalize">
                                <th class="text-sm">Produk</th>
                                <th class="text-sm">Nama</th>
                                <th class="text-sm">Rating</th>
                                <th class="text-sm">Ulasan</th>
                                <th class="text-sm">Status</th>
                                <th class="text-sm">Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- data will be fetched by DataTable -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal generate link -->
        <div class="modal fade" id="LinkModal" tabindex="-1" aria-labelledby="LinkModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="LinkModalLabel">Pilih Produk</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="product_id" class="form-label">Pilih Produk</label>
                            <select class="form-select" name="product_id" id="product_id">
                                <option value="">Pilih Produk</option>
                                <?php foreach ($products as $product) : ?>
                                    <option value="<?= $product['id'] ?>"><?= $product['name'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Nama / Nomor HP</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Custom username" value="<?= old('username') ?>" required>
                            <?php if (validation_show_error('username')) : ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('username') ?>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" id="generate" class="btn btn-primary">Generate Link Ulasan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


<?= $this->section('style') ?>
<?= $this->include('Layouts/DataTable') ?>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {
        // datatable
        $('#reviewTable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "<?= base_url('admin/reviews/list-api') ?>",
            order: [
                [3, 'desc']
            ],
            "columnDefs": [{
                target: 0,
                searchable: false,
            }],
            "columns": [{
                    "data": "product_id"
                },
                {
                    "data": "username"
                },
                {
                    "data": "rating"
                },
                {
                    "data": "review_text"
                },
                {
                    "data": "status"
                },
                {
                    "data": "created_at",
                    format: 'datetime'
                },
                {
                    "data": "action",
                    orderable: false
                }
            ]
        });
        // delete post
        $('#reviewTable').on('click', '.reviewDelete', function() {
            let id_review = $(this).data('id_review');
            if (confirm('Apakah anda yakin ingin menghapus ulasan ini?')) {
                $.ajax({
                    url: '<?= base_url('admin/reviews/delete') ?>',
                    type: 'POST',
                    data: {
                        id_review: id_review
                    },
                    success: function(response) {
                        $('#reviewTable').DataTable().ajax.reload();
                    }
                });
            }
        });
        // Buat post generate link baru
        $('#generate').on('click', function() {
            let product_id = $('#product_id').val();
            let username = $('#username').val();

            if (!product_id || product_id == '') {
                setNotify('Pilih produk terlebih dahulu', 2000, 'bg-danger');
                document.getElementById('product_id').focus();
                return;
            }

            if (!username || username == '') {
                setNotify('Masukkan username terlebih dahulu', 2000, 'bg-danger');
                document.getElementById('username').focus();
                return;
            }

            $.ajax({
                url: '<?= base_url('admin/reviews/create') ?>',
                type: 'POST',
                data: {
                    product_id: product_id,
                    username: username
                },
                success: function(response) {
                    if (response.status == 'failed') {
                        setNotify(response.message, 2000, 'bg-danger');
                        return;
                    } else if (response.status == 'success') {
                        // make copy to clipboard
                        navigator.clipboard.writeText(response.link);
                        setNotify('Link ulasan berhasil dibuat dan disalin ke clipboard');
                        // reset form
                        $('#product_id').val('');
                        $('#username').val('');
                    }
                    $('#LinkModal').modal('hide');
                    $('#reviewTable').DataTable().ajax.reload();
                },
            });
        });
        // when copyLink clicked, make copy to clipboard
        $('#reviewTable').on('click', '.copyLink', function() {
            let link = $(this).data('link');
            navigator.clipboard.writeText(link);
            setNotify('Link ulasan berhasil disalin ke clipboard');
        });
    });
</script>

<?= $this->endSection(); ?>