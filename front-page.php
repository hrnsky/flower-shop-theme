<?php

get_header();
?>

<main id="main" class="site-main">
    <?php get_template_part('template-parts/hero-section'); ?>
    <?php get_template_part('template-parts/product-grid'); ?>
    <?php get_template_part('template-parts/services-section'); ?>
    <?php get_template_part('template-parts/about-summary-section'); ?>
    <?php get_template_part('template-parts/testimonials-section'); ?>
    <?php get_template_part('template-parts/contact-info-section'); ?>
</main>

<?php
get_footer();