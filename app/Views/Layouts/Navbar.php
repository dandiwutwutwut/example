<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top border-bottom" id="topNav">
    <div class="container py-1">
        <div class="navbar-brand fw-bolder load-page fs-poppins" data-page="/"><?= getStore('name') ?: BASE_NAME ?></div>
        <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a href="<?= site_url('products') ?>" class="nav-link">Products</a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('reviews') ?>" class="nav-link">Reviews</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (session('isLoggedIn')) : ?>
                    <?php
                    $getUser = getUser();
                    ?>
                    <?php if ($getUser['role'] === 'admin') : ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-newspaper"></i> Posts
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= site_url('admin/posts') ?>">Posts</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/posts/create') ?>">Add Post</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-shield-check text-success"></i> <?= ucfirst($getUser['role']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= site_url('admin') ?>">List Product</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/product/create') ?>">Add Product</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/product/sort') ?>">Sort Product</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/payment') ?>">List Payment</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/setting') ?>">Web Setting</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/reviews') ?>">Reviews</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/users') ?>">List User</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/users-add') ?>">Add User</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/changelog') ?>">Changelog</a></li>
                            </ul>
                        </li>
                    <?php endif ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?= $getUser['name'] ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= site_url('user/profile') ?>">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('user/logout') ?>">
                                    <i class="bi bi-power"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else : ?>
                    <li class="nav-item">
                        <div class="nav-link load-page" data-page="contact">
                            <i class="bi bi-person-lines-fill"></i> Contact
                        </div>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>