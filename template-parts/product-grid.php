<?php
/**
 * Template part for displaying a grid of products.
 *
 * This template is now dynamic and handles filtering from URL parameters.
 *
 * @package Flower_Shop
 */

$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$args = array(
    'post_type'      => 'products',
    'posts_per_page' => 8,
    'paged'          => $paged,
);

// Handle search query
if ( isset( $_GET['s'] ) && ! empty( $_GET['s'] ) ) {
    $args['s'] = sanitize_text_field( $_GET['s'] );
}

// Handle category filtering from URL parameter
if ( isset( $_GET['product_cat'] ) && ! empty( $_GET['product_cat'] ) ) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'product_category',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_GET['product_cat'] ),
        ),
    );
}

$products_query = new WP_Query($args);

if ($products_query->have_posts()) : ?>
    <section class="product-grid-section">
        <div class="container">
            <h2 class="text-center section-title">Öne Çıkan Ürünler</h2>
            <div class="product-grid">
                <?php while ($products_query->have_posts()) : $products_query->the_post(); ?>
                    <div class="card product-card h-100">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="product-image-link">
                                <?php the_post_thumbnail('medium_large', ['class' => 'card-img-top']); ?>
                            </a>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                            <?php
                            // Assuming price is stored in a custom field named 'price'
                            $price = get_post_meta(get_the_ID(), '_price', true);
                            if (!empty($price)) : ?>
                                <p class="product-price"><?php echo esc_html($price); ?> TL</p>
                            <?php endif; ?>
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary mt-auto">Detayları Gör</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="pagination">
                <?php
                echo paginate_links(array(
                    'total' => $products_query->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                    'prev_text' => __('&laquo; Geri'),
                    'next_text' => __('İleri &raquo;'),
                ));
                ?>
            </div>
        </div>
    </section>
<?php
    wp_reset_postdata(); // Reset the post data to the main query
else : ?>
    <div class="container text-center">
        <p>Henüz ürün eklenmemiş.</p>
    </div>
<?php endif;
?>