<?php
/**
 * Template Name: Hakkımızda Sayfası
 */

get_header();
?>

<main id="main" class="site-main">

    <?php
    while ( have_posts() ) :
        the_post();
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header text-center py-5" style="background-color: var(--primary-color); color: var(--text-color);">
                <div class="container">
                    <h1 class="entry-title" style="font-family: var(--font-heading);"><?php the_title(); ?></h1>
                </div>
            </header>

            <div class="entry-content">
                <div class="container py-5">
                    <?php the_content(); // Page content from WordPress editor (Shop Story) ?>
                </div>

                <div class="mission-vision-section py-5" style="background-color: #fdfdfd;">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <h2 style="font-family: var(--font-heading);">Misyonumuz</h2>
                                <p class="text-muted">En taze çiçeklerle, en özel tasarımları birleştirerek müşterilerimizin duygularına tercüman olmak ve özel anlarını unutulmaz kılmak.</p>
                            </div>
                            <div class="col-md-6 mb-4">
                                <h2 style="font-family: var(--font-heading);">Vizyonumuz</h2>
                                <p class="text-muted">Yenilikçi ve sürdürülebilir çiçekçilik anlayışıyla, Türkiye'nin en sevilen ve tercih edilen butik çiçek markası olmak.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="team-section container py-5">
                    <h2 class="text-center mb-5" style="font-family: var(--font-heading);">Ekibimiz</h2>
                    <div class="row">
                        <?php
                        $args = array(
                            'post_type' => 'team_members',
                            'posts_per_page' => 4,
                        );
                        $team_query = new WP_Query($args);

                        if ($team_query->have_posts()) :
                            while ($team_query->have_posts()) : $team_query->the_post();
                        ?>
                                <div class="col-lg-3 col-md-6 mb-4 text-center">
                                    <div class="team-member-card">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <img src="<?php the_post_thumbnail_url('medium'); ?>" class="team-member-img mb-3" alt="<?php the_title_attribute(); ?>">
                                        <?php else : ?>
                                            <img src="https://placehold.co/300x300/f2f2f2/333333?text=<?php echo substr(get_the_title(), 0, 1); ?>" class="team-member-img mb-3" alt="<?php the_title_attribute(); ?>">
                                        <?php endif; ?>
                                        <h5 style="font-family: var(--font-heading);"><?php the_title(); ?></h5>
                                        <div class="text-muted small"><?php the_content(); ?></div>
                                    </div>
                                </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<p class="text-center col-12">Ekip üyeleri yakında eklenecek.</p>';
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </article>
    <?php
    endwhile; // End of the loop.
    ?>

</main><!-- #main -->

<?php
get_footer();
