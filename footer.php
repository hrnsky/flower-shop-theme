</div><!-- #content -->

    <footer id="colophon" class="site-footer py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4">
                    <h5 style="font-family: var(--font-heading); color: var(--secondary-color);">Hızlı Linkler</h5>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-white-50 text-decoration-none">Ana Sayfa</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Hakkımızda</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Ürünler</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">İletişim</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 style="font-family: var(--font-heading); color: var(--secondary-color);">İletişim</h5>
                    <ul class="list-unstyled small">
                        <li class="text-white-50">Adres: Çiçek Sokak No:123</li>
                        <li class="text-white-50">Telefon: +90 (216) 123 45 67</li>
                        <li class="text-white-50">Email: info@cicekdukkani.com</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 style="font-family: var(--font-heading); color: var(--secondary-color);">Çalışma Saatleri</h5>
                    <ul class="list-unstyled small">
                        <li class="text-white-50">Hafta İçi: 09:00 - 19:00</li>
                        <li class="text-white-50">Cumartesi: 10:00 - 17:00</li>
                        <li class="text-white-50">Pazar: Kapalı</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <div class="site-info text-center pt-3 small">
                &copy; <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?>. Tüm Hakları Saklıdır.
                <span class="sep"> | </span>
                <?php
                printf( esc_html__( 'Theme by %s.', 'flower-shop' ), '<a href="#" class="text-white-50 text-decoration-none">Gemini</a>' );
                ?>
            </div><!-- .site-info -->
        </div>
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>