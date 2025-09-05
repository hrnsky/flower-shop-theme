<?php
/**
 * The template for displaying all pages
 */

get_header();
?>

<main id="main" class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header text-center py-5 <?php echo has_post_thumbnail() ? 'has-featured-image' : ''; ?>" <?php echo has_post_thumbnail() ? 'style="background-image: url(' . get_the_post_thumbnail_url(get_the_ID(), 'full') . ');"' : 'style="background-color: var(--primary-color);"' ; ?>>
                <div class="container">
                    <h1 class="entry-title" style="font-family: var(--font-heading); color: <?php echo has_post_thumbnail() ? 'var(--secondary-color)' : 'var(--text-color)'; ?>;"><?php the_title(); ?></h1>
                </div>
            </header><!-- .entry-header -->

            <div class="entry-content container py-5">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'flower-shop' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div><!-- .entry-content -->

            <?php if ( get_edit_post_link() ) : ?>
                <footer class="entry-footer mt-4 container">
                    <?php
                    edit_post_link(
                        sprintf(
                            /* translators: %s: Name of current post. Only visible to screen readers. */
                            esc_html__( 'Edit %s', 'flower-shop' ),
                            '<span class="screen-reader-text">' . get_the_title() . '</span>'
                        ),
                        '<span class="edit-link"> ',
                        '</span>'
                    );
                    ?>
                </footer><!-- .entry-footer -->
            <?php endif; ?>
        </article><!-- #post-<?php the_ID(); ?> -->
    <?php
    endwhile; // End of the loop.
    ?>
</main><!-- #main -->

<?php
get_footer();