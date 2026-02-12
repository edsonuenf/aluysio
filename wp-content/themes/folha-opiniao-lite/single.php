<?php
/**
 * The template for displaying all single posts
 */

get_header();
?>

<div class="container site-content">
    <main id="primary" class="site-main">

        <?php
        while (have_posts()):
            the_post();

            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>

                    <div class="entry-meta">
                        <span class="posted-on">
                            <?php echo get_the_date(); ?>
                        </span>
                        <span class="byline">
                            <?php esc_html_e(' por ', 'folha-opiniao-lite'); ?>
                            <?php the_author(); ?>
                        </span>
                    </div>
                </header>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'folha-opiniao-lite'),
                        'after' => '</div>',
                    ));
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    /* translators: used between list items, there is a space after the comma */
                    $categories_list = get_the_category_list(esc_html__(', ', 'folha-opiniao-lite'));
                    if ($categories_list) {
                        /* translators: 1: list of categories. */
                        printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'folha-opiniao-lite') . '</span>', $categories_list);
                    }
                    ?>
                </footer>
            </article>

            <?php
            // If comments are open or we have at least one comment, load up the comment template.
            if (comments_open() || get_comments_number()):
                comments_template();
            endif;

        endwhile; // End of the loop.
        ?>

    </main><!-- #main -->

    <?php get_sidebar(); ?>
</div><!-- .container -->

<?php
get_footer();
