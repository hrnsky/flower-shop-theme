<?php
// template-parts/hero-section.php
?>
<section class="hero-section">
    <div class="container-fluid">
        <div class="row align-items-center g-0">
            <div class="col-lg-6 order-lg-2">
                <div class="hero-image" style="background-image: url('https://placehold.co/900x800/f2f2f2/c85a5a?text=Günün+Buketi');">
                    <?php // Resim CSS ile arkaplan olarak atanmıştır ?>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="hero-content p-5 text-center text-lg-start">
                    <h2 class="display-4" style="font-family: var(--font-heading);">Duygularınızı Çiçeklerle Anlatın</h2>
                    <p class="lead text-muted">Her duruma uygun, özenle hazırlanmış taze ve canlı aranjmanlarımızla tanışın.</p>
                    <a href="<?php echo esc_url('/?page_id=2505'); ?>" class="btn btn-lg mt-3" style="background-color: var(--accent-color); color: var(--secondary-color);">Koleksiyonu Keşfet</a>
                </div>
            </div>
        </div>
    </div>
</section>
