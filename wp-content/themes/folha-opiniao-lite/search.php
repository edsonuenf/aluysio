<?php
/**
 * The template for displaying search results pages
 */

get_header();
?>

<div class="container site-content">
    <main id="primary" class="site-main">

        <?php if (have_posts()): ?>

            <header class="page-header">
                <h1 class="page-title">
                    <?php
                    /* translators: %s: search query. */
                    printf(esc_html__('Search Results for: %s', 'folha-opiniao-lite'), '<span>' . get_search_query() . '</span>');
                    ?>
                </h1>
            </header>

            <?php
            /* Start the Loop */
            while (have_posts()):
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
                    </header>

                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
                <hr style="margin: 40px 0; border: 0; border-top: 1px solid var(--color-border-light);">
                <?php
            endwhile;

            the_posts_navigation();

        else:
            ?>
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title">
                        <?php esc_html_e('Nothing Found', 'folha-opiniao-lite'); ?>
                    </h1>
                </header>

                <div class="page-content">
                    <p>
                        <?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'folha-opiniao-lite'); ?>
                    </p>
                    <?php get_search_form(); ?>
                </div>
            </section>
            <?php
        endif;
        ?>

    </main><!-- #main -->

    <?php get_sidebar(); ?>
</div><!-- .container -->

<?php
get_footer();
