<?= $this->extend('Layouts/DashLayout') ?>

<?= $this->section('content') ?>
<div class="alert alert-info">
    Halo kak! terimakasih sudah memilih <strong>tokonata</strong>😊
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card mb-3">
            <div class="p-3 border-bottom">
                Informasi Website
            </div>
            <div class="card-body">
                <p>
                    <strong>Nstore</strong> adalah sebuah website katalog toko online sederhana yang dibuat dengan Codeigniter 4 dan Bootstrap 5.
                    web ini memiliki fungsi sebagai katalog toko online, jadi untuk fitur checkout, pembayaran, dll akan diarahkan menuju whatsapp.
                    <br><br>
                    Tujuan utama website ini dibuat adalah untuk mempermudah penjual produk digital yang ingin memiliki website toko online sederhana,
                    fungsinya agar mempermudah penjual untuk mengatur produk dan harga, juga membantu calon pembeli untuk melihat-lihat produk yang dijual.
                </p>
                <u>Beberapa fitur yang dibuat, terlalu panjang jika ditulis rinci, berikut ringkasannya;</u>
                <ol>
                    <li><strong>Mudah dipasang</strong> bahkan orang awam sekalipun tidak akan kebingungan.</li>
                    <li><strong>Ringan</strong> Bisa dipasang di shared hosting dengan spesifikasi rendah.</li>
                    <li><strong>Responsive</strong> Mendukung semua device</li>
                    <li><strong>Optimalisasi</strong> Mendukung SEO, OG Image, Lazy Loading, dll</li>
                    <li><strong>Share produk</strong> Setiap produk memiliki link yang bisa dibagikan ke sosial media.</li>
                    <li>
                        <strong>Admin Panel</strong> Website ini memiliki admin panel yang berguna untuk Admin dalam mengelola berbagai hal, seperti:
                        <ul>
                            <li>
                                Kelola produk (tambah, edit, hapus, urutkan, dll)
                            </li>
                            <li>
                                Kelola pengaturan website (favicon, thumbnail, nama website, deskripsi, tombol aksi, dll)
                            </li>
                            <li>
                                Kelola pesan direct ke whatsapp (pesan, custom, dll)
                            </li>
                        </ul>
                    </li>
                    <li>
                        <strong>User Panel</strong> Website ini memiliki user panel untuk Kelola profil (nama, email, password, dll)
                    </li>
                    <li>
                        <strong>Update Gratis</strong> jika ada update terbaru, kamu bisa mendapatkannya secara gratis.
                    </li>
                </ol>
                <br>
                <p class="text-capitalize">Lisensi website hanya berlaku untuk 1 domain saja, jika ingin menggunakan untuk domain lain, silahkan beli lisensi lagi.</p>
                <p>
                    <strong>Note:</strong><br>
                    Website ini masih dalam tahap pengembangan, jadi mohon maaf jika ada bug atau fitur yang belum tersedia.<br>
                    Jika kamu menemukan bug atau ingin request fitur yang tidak menyalahi (kapasitas) tujuan website,<br>
                    silahkan hubungi saya melalui facebook: <a href="https://fb.com/tsykiw" target="_blank">Anatasya</a>
                </p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="p-3 border-bottom">
                Informasi Perubahan pada Website
            </div>
            <div class="card-body">
                <ul>
                    <li class="mb-3">
                        <span class="badge bg-info">1 Februari 2025</span>
                        <span class="badge bg-dark">v2.1.3</span>
                        <ul class="mt-2">
                            <li>
                                <span class="badge bg-primary">Penambahan</span>
                                <ol>
                                    <li>(otomatis) Fitur ulasan produk dengan sistem rating dan review</li>
                                    <li>(otomatis) Halaman manajemen ulasan di admin panel</li>
                                    <li>(otomatis) Tampilan rating dan ulasan di halaman detail produk</li>
                                </ol>
                            </li>
                            <li class="mt-2">
                                <span class="badge bg-success">Perubahan</span>
                                <ol>
                                    <li>(backend) Optimasi query N+1 untuk meningkatkan performa</li>
                                    <li>(backend) Perbaikan struktur database untuk fitur ulasan</li>
                                </ol>
                            </li>
                        </ul>
                    </li>
                    <li class="mb-3">
                        <span class="badge bg-info">03 Juni 2024</span>
                        <span class="badge bg-dark">v2.1.2</span>
                        <ul class="mt-2">
                            <li>
                                <span class="badge bg-success">Perubahan</span>
                                <ol>
                                    <li>(manual) Tampilan footer yang lebih informatif</li>
                                    <li>(backend) db seeder untuk Admin, Setting </li>
                                    <li>(manual) Optional main JS (gunakan non min.js untuk custom)</li>
                                </ol>
                            </li>
                            <li class="mt-2">
                                <span class="badge bg-primary">Penambahan</span>
                                <ol>
                                    <li>(manual) background via hook js khusus halaman products</li>
                                    <li>(manual) Social proof khusus halaman products</li>
                                    <li>(otomatis) Info & news pada products + Full manage via admin</li>
                                </ol>
                            </li>
                        </ul>
                    </li>
                    <li class="mb-3">
                        <span class="badge bg-info">20 November 2023</span>
                        <span class="badge bg-dark">v2.1.0</span>
                        <ul class="mt-2">
                            <li>
                                <span class="badge bg-success">Perubahan</span>
                                <ol>
                                    <li>Merubah design sistem checkout agar lebih mudah dipahami.</li>
                                    <li>Merubah tampilan landing page agar lebih menarik.</li>
                                    <li>Menghapus preferensi custom pesan ke wa (Admin)</li>
                                </ol>
                            </li>
                            <li class="mt-2">
                                <span class="badge bg-primary">Penambahan</span>
                                <ol>
                                    <li>Menambahkan sistem checkout dengan quantity dan metode pembayaran yang bisa ditentukan lebih bebas.</li>
                                    <li>Menambahkan sistem pengaturan metode pembayaran.</li>
                                </ol>
                            </li>
                        </ul>
                    </li>
                    <li class="mb-3">
                        <span class="badge bg-info">30 Oktober 2023</span>
                        <span class="badge bg-dark">v2.0.2</span>
                        <ul class="mt-2">
                            <li>
                                <span class="badge bg-success">Perubahan</span>
                                <ol>
                                    <li>
                                        Merubah total jumlah card produk (sm = 2) (md = 3) (lg = 4) (xl = 5).
                                    </li>
                                    <li>
                                        Merubah footer credit agar lebih rapih.
                                    </li>
                                    <li>
                                        Merubah tampilan scrollbar, select text dll.
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-2">
                                <span class="badge bg-primary">Penambahan</span>
                                <ol>
                                    <li>Menambahkan desain baru pada halaman utama.</li>
                                    <li>Menambahkan AOS:<br>
                                        Landing page sederhana ala-ala dengan animasi yang keren.
                                    </li>
                                </ol>
                            </li>
                        </ul>
                    </li>
                    <li class="mb-3">
                        <span class="badge bg-info">17 Oktober 2023</span>
                        <span class="badge bg-dark">v2.0.1</span>
                        <ul class="mt-2">
                            <li>
                                <span class="badge bg-success">Perubahan</span>
                                <ol>
                                    <li>
                                        Merubah ukuran modal popup saat produk di klik untuk screen medium-down.
                                    </li>
                                    <li>
                                        Memperbaiki bug pada OG icon image yang tidak terupdate.
                                    </li>
                                    <li>
                                        Memperbaiki tidak bisa newlines pada template pesan.
                                    </li>
                                    <li>
                                        Memperbaiki ukuran card produk agar memiliki ukuran panjang yang sama setiap barisnya.
                                    </li>
                                    <li>
                                        Memperbaiki ukuran notifikasi jika terlalu panjang. Sebelumnya dia offside melebihi ukuran layar. Sekarang dia akan membuatnya menjadi beberapa baris.
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-2">
                                <span class="badge bg-primary">Penambahan</span>
                                <ol>
                                    <li>Menambahkan desain baru pada share-url produk.</li>
                                    <li>Menambahkan owl-carousel pada produk:<br>
                                        Sekarang kamu sudah bisa menambahkan beberapa gambar pada produk agar lebih menarik, fitur ini opsional ya! jadi kamu bisa gunakan atau tidak juga terserah.
                                    </li>
                                </ol>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <span class="badge bg-info">10 Oktober 2023</span>
                        <span class="badge bg-dark">v2.0</span>
                        <ul class="mt-2">
                            <li>
                                <span class="badge bg-success">Perubahan</span>
                                <ol>
                                    <li>
                                        Memperbarui pengaturan website menjadi lebih mudah dikelola.<br> Seperti mengubah favicon, thumbnail produk, nama website, tombol CTA dan lain-lain.
                                    </li>
                                    <li>
                                        Menyesuaikan ukuran card jika produk memiliki judul yang panjang.
                                    </li>
                                    <li>
                                        Custom klik beli pada card produk, memiliki 2 opsi bisa menggunakan tombol atau langsung klik card.
                                    </li>
                                    <li>
                                        Mendesign ulang tampilan dan sistem pada <strong>Manage Product</strong> agar lebih mudah dikelola.
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-3">
                                <span class="badge bg-primary">Penambahan</span>
                                <ol>
                                    <li>Sistem update Database sekarang tidak perlu ribet upload SQL baru dan memperbarui setiap kolom jika ada update.</li>
                                    <li>
                                        Menambahkan sistem OG Image Meta Tag untuk mempermudah SEO.
                                    </li>
                                    <li>
                                        Menambahkan fitur Admin <strong>Sort Product</strong> untuk mengubah urutan produk.
                                    </li>
                                    <li>
                                        Menambahkan fitur custom input untuk setiap produk (jika diperlukan).<br> Agar mempermudah penjual yang memerlukan input lain sepert (email, username, nomor telepon, dll)
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-3">
                                Masih banyak lagi, tapi tidak bisa disebutkan satu persatu 😁 (lupa)
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>