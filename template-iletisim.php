<?php
/**
 * Template Name: İletişim Sayfası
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
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="text-center">
                                <?php the_content(); // You can add introductory text from the editor ?>
                                <p class="lead">Bize aşağıdaki formdan, telefon veya e-posta ile ulaşabilirsiniz.</p>
                            </div>

                            <hr class="my-5">

                            <h2 class="text-center mb-4" style="font-family: var(--font-heading);">İletişim Formu</h2>
                            <div class="contact-form-wrapper p-4 border rounded" style="background-color: #fdfdfd;">
                                <div class="alert alert-info">Not: Bu form şu an için aktif değildir. Aktif hale getirmek için Contact Form 7 gibi bir eklenti kurulmalıdır.</div>
                                <form>
                                    <div class="mb-3">
                                        <label for="contactName" class="form-label">Adınız Soyadınız</label>
                                        <input type="text" class="form-control" id="contactName" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactEmail" class="form-label">E-posta Adresiniz</label>
                                        <input type="email" class="form-control" id="contactEmail" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactSubject" class="form-label">Konu</label>
                                        <input type="text" class="form-control" id="contactSubject" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactMessage" class="form-label">Mesajınız</label>
                                        <textarea class="form-control" id="contactMessage" rows="5" disabled></textarea>
                                    </div>
                                    <button type="submit" class="btn" style="background-color: var(--accent-color); color: var(--secondary-color);" disabled>Gönder</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="google-maps-section">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96340.5318121123!2d28.99838038520765!3d41.02243472240178!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cab9e7a777a763%3A0x44e42036b866f26b!2sKad%C4%B1k%C3%B6y%2F%C4%B0stanbul!5e0!3m2!1str!2str!4v1663333333333" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </article>
    <?php
    endwhile; // End of the loop.
    ?>

</main><!-- #main -->

<?php
get_footer();
