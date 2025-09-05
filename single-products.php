<?php
/**
 * The template for displaying all single product posts
 *
 * @package Flower_Shop
 */

get_header();
?>

<main id="main" class="site-main py-5">
    <div class="container">
        <?php
        while ( have_posts() ) : the_post();
        ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('product-single'); ?>>
                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="product-image-wrapper">
                                <?php the_post_thumbnail('large', ['class' => 'img-fluid rounded shadow-sm']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6 product-details">
                        <header class="entry-header">
                            <?php the_title('<h1 class="entry-title display-4">', '</h1>'); ?>
                            <div class="product-categories mb-3">
                                <?php
                                $terms = get_the_terms( get_the_ID(), 'product_category' );
                                if ( $terms && ! is_wp_error( $terms ) ) : 
                                    $category_names = array();
                                    foreach ( $terms as $term ) {
                                        $category_names[] = '<a href="' . esc_url( get_term_link( $term->term_id, 'product_category' ) ) . '">' . esc_html( $term->name ) . '</a>';
                                    }
                                    echo '<span class="badge bg-info">Kategori: ' . implode( ', ', $category_names ) . '</span>';
                                endif;
                                ?>
                            </div>
                        </header><!-- .entry-header -->

                        <?php
                        $price = get_post_meta(get_the_ID(), '_price', true);
                        if (!empty($price)) :
                        ?>
                            <div class="product-price fs-2 mb-3">
                                <strong><?php echo esc_html($price); ?> TL</strong>
                            </div>
                        <?php endif; ?>

                        <?php
                        $stock_quantity = get_post_meta(get_the_ID(), '_stock_status', true);
                        // Check if stock quantity is set and is a numeric value
                        if ($stock_quantity !== '' && is_numeric($stock_quantity)) {
                            if ($stock_quantity > 0) {
                                echo '<div class="stock-status mb-3"><span class="badge bg-success">Stokta: ' . esc_html($stock_quantity) . ' adet</span></div>';
                            } else {
                                echo '<div class="stock-status mb-3"><span class="badge bg-danger">Tükendi</span></div>';
                            }
                        }
                        ?>

                        <div class="entry-content mb-4">
                            <?php the_content(); ?>
                        </div><!-- .entry-content -->

                        <div class="order-form mb-4">
                            <form action="/contact" method="GET">
                                <input type="hidden" name="product" value="<?php echo esc_attr(get_the_title()); ?>">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label"><strong>Adet:</strong></label>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" class="form-control" style="width: 100px;">
                                </div>
                                <div class="mb-3">
                                    <label for="note" class="form-label"><strong>Notunuz:</strong></label>
                                    <textarea id="note" name="note" rows="3" class="form-control" placeholder="Kart mesajı, özel istekler vb."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg">Siparişi İlet</button>
                            </form>
                        </div>

                        <div class="social-share">
                            <h5 class="share-title">Bu Ürünü Paylaş:</h5>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i> Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>" target="_blank" class="social-icon"><i class="fab fa-twitter"></i> Twitter</a>
                            <a href="https://api.whatsapp.com/send?text=<?php the_title(); ?> <?php the_permalink(); ?>" target="_blank" class="social-icon"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        </div>

                    </div>
                </div>
            </article><!-- #post-<?php the_ID(); ?> -->
        <?php
        endwhile; // End of the loop.
        ?>

        <div class="related-products mt-5">
            <h2 class="text-center mb-4">Benzer Ürünler</h2>
            <?php // Placeholder for similar products query. For now, showing latest 3 products.
            $related_args = [
                'post_type' => 'products',
                'posts_per_page' => 3,
                'post__not_in' => [get_the_ID()],
            ];
            $related_query = new WP_Query($related_args);
            if ($related_query->have_posts()) : ?>
                <div class="row">
                    <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                        <div class="col-md-4">
                            <div class="card product-card h-100">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium', ['class' => 'card-img-top']); ?>
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                    <?php $rel_price = get_post_meta(get_the_ID(), '_price', true);
                                    if (!empty($rel_price)) : ?>
                                        <p class="product-price"><?php echo esc_html($rel_price); ?> TL</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php 
            wp_reset_postdata();
            endif; ?>
        </div>

    </div>
</main><!-- #main -->

<?php
get_footer();
