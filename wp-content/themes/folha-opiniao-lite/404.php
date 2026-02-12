<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header();
?>

<div class="container site-content">
    <main id="primary" class="site-main">

        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title">
                    <?php esc_html_e('Oops! That page can&rsquo;t be found.', 'folha-opiniao-lite'); ?>
                </h1>
            </header>

            <div class="page-content">
                <p>
                    <?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'folha-opiniao-lite'); ?>
                </p>

                <?php get_search_form(); ?>
            </div><!-- .page-content -->
        </section><!-- .error-404 -->

    </main><!-- #main -->

    <?php get_sidebar(); ?>
</div><!-- .container -->

<?php
get_footer();
