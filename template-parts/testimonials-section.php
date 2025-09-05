<?php
// template-parts/testimonials-section.php
?>
<section class="testimonials-section py-5" style="background-color: #fdfdfd;">
    <div class="container">
        <h2 class="text-center mb-5" style="font-family: var(--font-heading);">Müşterilerimiz Ne Diyor?</h2>
        <div class="row">
            <?php
            $args = array(
                'post_type' => 'testimonials',
                'posts_per_page' => 3,
            );
            $testimonials = new WP_Query($args);

            if ($testimonials->have_posts()) :
                while ($testimonials->have_posts()) : $testimonials->the_post();
            ?>
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100 text-center testimonial-card p-4">
                            <div class="testimonial-image-wrapper mb-3">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php the_post_thumbnail_url([100, 100]); ?>" class="testimonial-image" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="https://placehold.co/100x100/f2f2f2/333333?text=<?php echo substr(get_the_title(), 0, 1); ?>" class="testimonial-image" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <blockquote class="blockquote mb-0">
                                    <p class="text-muted fst-italic">"<?php echo get_the_content(); ?>"</p>
                                    <footer class="blockquote-footer mt-3" style="font-family: var(--font-heading);"><?php the_title(); ?></footer>
                                </blockquote>
                                <div class="star-rating mt-2" style="color: #FFD700;">
                                    ★★★★★ <?php // Placeholder for star rating ?>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<div class="col-12"><p class="text-center">Henüz müşteri yorumu eklenmemiş.</p></div>';
            endif;
            ?>
        </div>
    </div>
</section>
