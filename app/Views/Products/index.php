<!-- Modal -->
<div class="modal fade" id="productOpen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="productOpenLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-md-down modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="productOpenLabel">Order Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="contentProduct"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="buyNow"><i class="bi bi-cart"></i> Beli Sekarang</button>
                <button type="button" class="btn btn-secondary" data-bs-target="#productShare" data-bs-toggle="modal">
                    <i class="bi bi-share"></i>
                </button>
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i></button>
            </div>
        </div>
    </div>
</div>
<!-- modal Share product -->
<div class="modal fade" id="productShare" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" aria-labelledby="productShareLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="d-flex justify-content-between p-3">
                <h1 class="modal-title fs-4 fw-medium" id="productShareLabel">Share Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <!-- show few methode to share (facebook, x, whatsapp, email) -->
                <div class="row g-0 row-cols-4 gap-cols-2 mb-4">
                    <div class="d-flex flex-column text-center align-items-center" onclick="shareLink('facebook')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 448 512">
                            <path fill="#1877f2" d="M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h137.25V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48c27.14 0 55.52 4.84 55.52 4.84v61h-31.27c-30.81 0-40.42 19.12-40.42 38.73V256h68.78l-11 71.69h-57.78V480H400a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48z" />
                        </svg>
                        <div class="mt-2 fs-6 fw-lighter">Facebook</div>
                    </div>
                    <div class="d-flex flex-column text-center align-items-center" onclick="shareLink('x')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 448 512">
                            <path fill="currentColor" d="M64 32C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h320c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm297.1 84L257.3 234.6L379.4 396h-95.6L209 298.1L123.3 396H75.8l111-126.9L69.7 116h98l67.7 89.5l78.2-89.5h47.5zm-37.8 251.6L153.4 142.9h-28.3l171.8 224.7h26.3z" />
                        </svg>
                        <div class="mt-2 fs-6 fw-lighter">X</div>
                    </div>
                    <div class="d-flex flex-column text-center align-items-center" onclick="shareLink('whatsapp')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24">
                            <path fill="#45c655" d="M22 6.55a12.61 12.61 0 0 0-.1-1.29a4.29 4.29 0 0 0-.37-1.08a3.66 3.66 0 0 0-.71-1a3.91 3.91 0 0 0-1-.71a4.28 4.28 0 0 0-1.08-.36A10.21 10.21 0 0 0 17.46 2H6.55a12.61 12.61 0 0 0-1.29.1a4.29 4.29 0 0 0-1.08.37a3.66 3.66 0 0 0-1 .71a3.91 3.91 0 0 0-.71 1a4.28 4.28 0 0 0-.36 1.08A10.21 10.21 0 0 0 2 6.54v10.91a12.61 12.61 0 0 0 .1 1.29a4.29 4.29 0 0 0 .37 1.08a3.66 3.66 0 0 0 .71 1a3.91 3.91 0 0 0 1 .71a4.28 4.28 0 0 0 1.08.36a10.21 10.21 0 0 0 1.28.11h10.91a12.61 12.61 0 0 0 1.29-.1a4.29 4.29 0 0 0 1.08-.37a3.66 3.66 0 0 0 1-.71a3.91 3.91 0 0 0 .71-1a4.28 4.28 0 0 0 .36-1.08a10.21 10.21 0 0 0 .11-1.28V6.55ZM12.23 19a7.12 7.12 0 0 1-3.43-.9l-3.8 1l1-3.72a7.11 7.11 0 0 1-1-3.58a7.18 7.18 0 1 1 7.23 7.2Zm0-13.13A6 6 0 0 0 7.18 15l.14.23l-.6 2.19L9 16.8l.22.13a6 6 0 0 0 3 .83a6 6 0 0 0 6-6a6 6 0 0 0-6-6Zm3.5 8.52a1.82 1.82 0 0 1-1.21.85a2.33 2.33 0 0 1-1.12-.07a8.9 8.9 0 0 1-1-.38a8 8 0 0 1-3.06-2.7a3.48 3.48 0 0 1-.73-1.85a2 2 0 0 1 .63-1.5a.65.65 0 0 1 .48-.22H10c.11 0 .26 0 .4.31s.51 1.24.56 1.33a.34.34 0 0 1 0 .31a1.14 1.14 0 0 1-.18.3c-.09.11-.19.24-.27.32s-.18.18-.08.36a5.56 5.56 0 0 0 1 1.24a5 5 0 0 0 1.44.89c.18.09.29.08.39 0s.45-.52.57-.7s.24-.15.4-.09s1.05.49 1.23.58s.29.13.34.21a1.56 1.56 0 0 1-.07.78Z" />
                        </svg>
                        <div class="mt-2 fs-6 fw-lighter">WhatsApp</div>
                    </div>
                    <div class="d-flex flex-column text-center align-items-center" onclick="shareLink('email')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6m-2 0l-8 5l-8-5h16m0 12H4V8l8 5l8-5v10Z" />
                        </svg>
                        <div class="mt-2 fs-6 fw-lighter">Email</div>
                    </div>
                </div>
                <script>
                    function shareLink(param) {
                        let urlShare = window.location.origin + `/p/${sessionStorage.getItem("currentProduct")}`;
                        let urlShareEncode = encodeURIComponent(urlShare);
                        let userAgent = window.navigator.userAgent.toLowerCase();
                        // open link condition
                        function openLink(url) {
                            var isAppleDevice = /mac|macintosh|macintel|macppc|mac68k|macos|ipad|iphone|ipod/.test(userAgent) && !window.MSStream;
                            if (isAppleDevice) {
                                location.href = url;
                            } else {
                                window.open(url, '_blank');
                            }
                        }
                        // switch case to open link
                        switch (param) {
                            case "facebook":
                                openLink(`https://www.facebook.com/sharer/sharer.php?u=${urlShareEncode}`);
                                break;
                            case "whatsapp":
                                openLink(`https://api.whatsapp.com/send?text=${urlShareEncode}`);
                                break;
                            case "email":
                                let title = $("#productShare .modal-title").text();
                                openLink(`mailto:?subject=${title}&body=${urlShareEncode}`);
                                break;
                            case "x":
                                openLink(`https://twitter.com/intent/tweet?url=${urlShareEncode}`);
                            default:
                                break;
                        }
                    }
                </script>
                <!-- show input to pass the url by manual copy -->
                <div class="input-group">
                    <input type="text" class="form-control" name="productShare" value="" readonly>
                    <button class="btn btn-outline-secondary copyBtn" data-text="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-copy" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V2Zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H6ZM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1h1v1a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1v1H2Z" />
                        </svg>
                        Salin
                    </button>
                </div>
            </div>
            <div class="p-3 row justify-content-end">
                <div class="col-6 d-grid">
                    <button class="btn btn-dark" data-bs-target="#productOpen" data-bs-toggle="modal">Kembali</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- modal show image -->
<div class="modal" id="bannerImage" data-bs-keyboard="true" aria-hidden="true" aria-labelledby="bannerImageLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content position-relative">
            <div class="position-absolute top-0 end-0 p-3">
                <button type="button" class="btn-close" id="closeBanner"></button>
            </div>
            <div class="position-absolute bottom-0 start-0 p-3">
                <button type="button" class="btn btn-dark btn-sm" id="todayClose">Jangan Tampilkan Hari Ini</button>
            </div>
            <img src="<?= base_url('assets/images/svg/loading.svg') ?>" data-src="https://placehold.co/900x500?text=NATASTORE\n900x500" class="img-fluid lazy-load-image" alt="banner">
        </div>
    </div>
</div>
<?php if ($products) : ?>

    <?= $this->include('Products/carousel') ?>

    <!-- Products -->
    <div class="products">
        <div id="product-search" class="row align-items-center mb-3">
            <div class="col-lg-6" style="z-index: 999;">
                <div class="input-group">
                    <input class="form-control" id="search-item" placeholder="Cari produk favorit">
                    <datalist id="productListOption">
                        <?php foreach (list_category() as $cat) : ?>
                            <option value="<?= $cat ?>" data-category="<?= $cat ?>">
                            <?php endforeach ?>
                    </datalist>
                    <button class="btn btn-outline-secondary d-none" type="button" id="close-productList"><i class="bi bi-x-circle-fill"></i></button>
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Category</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <div class="dropdown-item category-filter" data-category="">Semua</div>
                        </li>
                        <?php foreach (list_category() as $cat) : ?>
                            <li>
                                <div class="dropdown-item category-filter" data-category="<?= $cat ?>"><?= $cat ?></div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row g-2 g-lg-3 row-cols-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5" id="products">
            <div id="not-found" class="super-center d-none" style="z-index: -1;">
                <div class="d-flex mt-5 pt-5">
                    <div class="col-10 col-md-6 mx-auto mt-5">
                        <img src="<?= base_url('assets/images/svg/loading.svg') ?>" data-src="<?= base_url('assets/images/svg/undraw_empty_re_opql.svg') ?>" alt="empty" class="img-fluid lazy-load-image">
                        <div class="fs-poppins text-center fs-4 py-3">Produk tidak ditemukan</div>
                    </div>
                </div>
            </div>
            <!-- Product -->
            <?php foreach ($products as $p) : ?>
                <div class="col <?= getStore('btn_order_type') === 'area' ? 'click-via-col' : '' ?>" data-slug="<?= $p['slug'] ?>" data-og="<?= $p['og_image'] ?: getStore('og_main') ?>">
                    <div class="card card-product h-100" data-product-status="<?= $p['status'] ? 'tersedia' : 'habis' ?>">
                        <div class="product border-bottom" style="background-color: <?= $p['image_color'] ?: 'whitesmoke' ?>;">
                            <button type="button" class="btn btn-light border product-buy  <?= getStore('btn_order_type') === 'area' ? 'd-none' : 'd-block' ?>" data-slug="<?= $p['slug'] ?>">
                                <i class="bi bi-bag-check"></i>
                                Beli
                            </button>
                            <img src="<?= base_url("assets/images/svg/loading.svg") ?>" data-src="<?= base_url('assets/images/product/' . $p['image']) ?>" class="img-fluid lazy-load-image" alt="<?= $p['name'] ?>" style="width: <?= $p['image_width'] ?: '100%' ?>;" />
                            <?= generateBadge($p['badge'], get_discount($p['price'], $p['price_discount'])) ?>
                            <div class="sent border-top border-end">Proses <?= $p['time_send'] ? $p['time_send'] . ' Jam' : 'Instant' ?></div>
                        </div>
                        <div class="card-body">
                            <small class="text-capitalize"><?= $p['category'] ?></small>
                            <h6 class="fw-semibold text-capitalize product-title"><?= character_limiter($p['name'], 50) ?></h6>
                            <div class="price">
                                <?php if (!$p['hide_price']) : ?>
                                    <small style="font-size: small;"><s class="text-danger"><?= rupiah($p['price']) ?></s></small>
                                    <br class="d-md-none">
                                <?php endif ?>
                                <span class="fw-semibold text-primary"><?= rupiah($p['price_discount']) ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between fs-12 text-uppercase">
                                <?php if ($p['status']) : ?>
                                    <div class="fw-normal text-success"><i class="bi bi-check-circle-fill"></i> Tersedia</div>
                                <?php else : ?>
                                    <div class="fw-normal text-danger"><i class="bi bi-x-circle-fill"></i> Habis</div>
                                <?php endif; ?>
                                <?php if (session('username') && getUser('role') === 'admin') : ?>
                                    <a href="<?= site_url('admin/product/edit/' . $p['id']) ?>" class="link-secondary link-offset-2 link-underline link-underline-opacity-0"><i class="bi bi-pencil"></i> Edit</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else : ?>
    <div class="row justify-content-center row-column">
        <div class="col-12 mt-5 pt-5" style="z-index: 2;">
            <div class="fs-2 fw-bolder text-center text-capitalize mb-3">
                Maaf Toko belum memiliki produk
            </div>
        </div>
        <div class="col-6 mt-5">
            <img src="<?= base_url('assets/images/svg/loading.svg') ?>" data-src="<?= base_url('assets/images/svg/undraw_pilates_ltw9.svg') ?>" alt="I can fly" class="w-75 img-fluid lazy-load-image d-flex mx-auto">
        </div>
        <?php if (getUser('role') === 'admin') : ?>
            <div class="col-lg-12">
                <div class="fs-4 fw-bold text-center text-capitalize mt-5">
                    <a href="<?= site_url('admin/product/create') ?>" class="btn btn-dark btn-lg rounded-pill shadow px-4">Tambah Produk</a>
                </div>
            </div>
        <?php endif ?>
    </div>
<?php endif ?>

<?= $this->include('Products/info_news') ?>

<?= $this->include('Products/pembelian'); ?>

<script>
    $(".product-buy").each(function(index, element) {
        let slug = $(this).data("slug");
        let count = $(".product-buy[data-slug='" + slug + "']").length;
        if (count > 1) {
            $(".product-buy[data-slug='" + slug + "']:gt(0)").attr("data-slug", slug + "-" + count);
        }
        if ($(this).parents(".card").data("product-status") === "habis") {
            $(this).attr("disabled", true).text("Habis");
            $(this).parents(".col").appendTo("#products");
        }
    });

    function setModalProduct(slug) {
        let product = $(`[data-slug="${slug}"]`);
        let title = product.parents(".card").find("h6").text();
        $("#productOpen .modal-title").html(title);
        $("#productOpen .modal-body").html(`<div class="w-100 p-3">Memuat...</div`);
        $("#productOpen .modal-body").load("./product/detail/" + slug, function() {
            setNotify("Pilih variant dan methode pembayaran");
            sessionStorage.setItem("currentProduct", slug);
            $("#productOpen").modal("show");
            applyLazyLoading();
            $(".copyBtn").data('text', slug);
        });
        // set on second modal
        $("#productShare .modal-title").html(title);
        let urlShare = window.location.origin + `/p/${slug}`;
        $("input[name='productShare']").val(urlShare);
    }

    function closeModal() {
        sessionStorage.removeItem("currentProduct");
        $("#productOpen").modal("hide");
    }

    function filterProduct(value) {
        $(".card-product").filter(function() {
            var parent = $(this).parents(".col");
            parent.toggle($(this).text().toLowerCase().indexOf(value) > -1);
            $("#not-found").toggleClass("d-none", $(".col:visible").length > 0);
        });
    }

    function sortByPrice(value) {
        var products = $("#products .col").sort(function(a, b) {
            var priceA = $(a).find(".price .text-primary").text().replace("Rp", "").replace(".", "").replace(",", "");
            var priceB = $(b).find(".price .text-primary").text().replace("Rp", "").replace(".", "").replace(",", "");
            if (value == "asc") {
                return priceA - priceB;
            } else {
                return priceB - priceA;
            }
        });
        products.appendTo("#products");
    }

    $(document).ready(function() {
        // show bannerImage modal if not exist in local storage or expired
        let today = new Date();
        if (!localStorage.getItem("bannerImage") || localStorage.getItem("bannerImage") < today.getDate()) {
            setTimeout(function() {
                // $("#bannerImage").modal("show");
            }, 3000);
        }
        // close banner
        $("#closeBanner").click(function() {
            $("#bannerImage").modal("hide");
        });
        // close bannerImage modal daily
        $("#todayClose").click(function() {
            localStorage.setItem("bannerImage", today.getDate());
            $("#bannerImage").modal("hide");
        });

        $("#search-item").on("keyup", function() {
            $("#close-productList").removeClass("d-none");
            filterProduct($(this).val().toLowerCase());
        });

        $(".category-filter").click(function(e) {
            let category = $(this).data("category")
            filterProduct(category.toLowerCase());
        });

        $("#close-productList").click(function(e) {
            $("#search-item").val("");
            filterProduct("");
            $("#close-productList").addClass("d-none");
        });

        $(".sort-filter").click(function(e) {
            $(this).removeClass("btn-outline-secondary").addClass("btn-secondary");
            $(".sort-filter").not(this).addClass("btn-outline-secondary").removeClass("btn-secondary");
            let sort = $(this).data("sort")
            sortByPrice(sort.toLowerCase());
        });

        $(".product-buy, .click-via-col").click(function(event) {
            var parent = $(this).parents(".col");
            var slug = $(this).data("slug");
            var og = parent.data("og");
            console.log(parent);
            setNotify(`<i class="bi bi-patch-exclamation me-1"></i> Mohon tunggu sebentar...`)
            $("#search-item").val("");
            setModalProduct(slug);
        });

        $("button[data-bs-dismiss]").click(function(e) {
            closeModal();
            filterProduct("");
        });

        $(".copyBtn").on("click", function() {
            var text = $(this).data('text');
            var urlShare = window.location.origin + `/p/${text}`;
            navigator.clipboard.writeText(urlShare)
                .then(function() {
                    setNotify('Berhasil menyalin url produk', 3000, 'bg-success text-white');
                })
                .catch(function(err) {
                    setNotify('Gagal menyalin url produk', 3000, 'bg-danger text-white');
                })
        });

        let currentProduct = sessionStorage.getItem("currentProduct") || null;
        if (currentProduct) {
            let product = $(`[data-slug="${currentProduct}"]`);
            if (product.length > 0) {
                let status = product.parents(".card").data("product-status");
                if (status === "tersedia") {
                    setModalProduct(currentProduct);
                    return;
                } else {
                    setNotify("Produk tidak lagi tersedia");
                }
            }
        }
    });
</script>