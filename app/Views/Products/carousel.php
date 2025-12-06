<style>
    .card-marquee {
        margin-top: -10px;
        background: rgba(255, 255, 255, 0.80);
        backdrop-filter: blur(10px);
    }
</style>

<div class="owl-carousel owl-theme">
    <div>
        <img src="https://placehold.co/1280x426/EEE/31343C?text=NSTORE\nCarousel 1" class="rounded mx-auto d-block carousel-fit" alt="Carousel 1">
    </div>
    <div>
        <img src="https://placehold.co/1280x426/EEE/31343C?text=NSTORE\nCarousel 2" class="rounded mx-auto d-block carousel-fit" alt="Carousel 2">
    </div>
    <div>
        <img src="https://placehold.co/1280x426/EEE/31343C?text=NSTORE\nCarousel 3" class="rounded mx-auto d-block carousel-fit" alt="Carousel 3">
    </div>
</div>

<!-- <div class="card card-marquee py-2 px-3">
    <marquee behavior="" direction="">
        Selamat datang di Silaku, Transaksi dapat dilakukan Pukul 08:00 s/d 23.45 WIB. Terimah Kasih
    </marquee>
</div> -->

<script>
    $(document).ready(function() {
        var owl = $('.owl-carousel');
        owl.owlCarousel({
            items: 1,
            lazyLoad: false,
            margin: 10,
            loop: true,
            autoHeight: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                }
            }
        });
        owl.on('mousewheel', '.owl-stage', function(e) {
            if (e.deltaY > 0) {
                owl.trigger('next.owl');
            } else {
                owl.trigger('prev.owl');
            }
            e.preventDefault();
        });
        // jika scroll mouse di atas carousel maka carousel akan berhenti
        owl.on('mouseover', function() {
            owl.trigger('stop.owl.autoplay');
        });
    });
</script>