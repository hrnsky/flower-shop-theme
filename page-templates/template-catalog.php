<?php
/**
 * Template Name: Ürün Kataloğu
 * Description: A page template for displaying a grid of all products with filter options.
 *
 * @package Flower_Shop
 */

get_header();
?>

<main id="main" class="site-main py-5">
    <div class="container">
        <header class="page-header mb-5">
            <h1 class="page-title text-center"><?php the_title(); ?></h1>
        </header>

        <div class="row">
            <div class="col-lg-3">
                <aside class="widget-area" id="product-filters">
                    <!-- Search Filter -->
                    <div class="widget widget_search">
                        <h4 class="widget-title">Ürün Ara</h4>
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url( get_permalink() ); ?>">
                            <label>
                                <span class="screen-reader-text">Ara:</span>
                                <input type="search" class="search-field form-control" placeholder="Ürün adı..." value="<?php echo get_search_query(); ?>" name="s" />
                            </label>
                            <button type="submit" class="search-submit btn btn-primary mt-2">Ara</button>
                        </form>
                    </div>

                    <!-- Category Filter -->
                    <div class="widget widget_categories">
                        <h4 class="widget-title">Kategoriler</h4>
                        <ul>
                            <?php
                            $catalog_url = get_permalink();
                            $categories = get_terms( array(
                                'taxonomy'   => 'product_category',
                                'hide_empty' => false,
                            ) );
                            // Link to all products (clear filter)
                            echo '<li class="cat-item"><a href="' . esc_url($catalog_url) . '">Tümü</a></li>';
                            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                                foreach ( $categories as $category ) {
                                    $cat_url = add_query_arg( 'product_cat', $category->slug, $catalog_url );
                                    echo '<li class="cat-item"><a href="' . esc_url( $cat_url ) . '">' . esc_html( $category->name ) . '</a></li>';
                                }
                            }
                            ?>
                        </ul>
                    </div>

                    <?php // Placeholder for Price Filter ?>

                </aside>
            </div>
            <div class="col-lg-9">
                <?php
                // We will use the existing product grid template part.
                // The query inside product-grid.php might need adjustments for filtering.
                get_template_part('template-parts/product-grid');
                ?>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
