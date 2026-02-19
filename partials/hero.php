<section class="hero">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <?php foreach ($heroSlides as $slide): ?>
                <div class="swiper-slide" style="background-image:url('<?= e($slide['image']) ?>')">
                    <div class="hero-overlay">
                        <h1><?= e($slide['title']) ?></h1>
                        <p><?= e($slide['subtitle']) ?></p>
                        <a class="btn" href="/candles.php">Δες τη συλλογή</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
