<?php
/**
 * The template for displaying archive pages
 */

get_header();
?>

<div class="container site-content">
    <main id="primary" class="site-main">

        <?php if (have_posts()): ?>

            <header class="page-header">
                <?php
                the_archive_title('<h1 class="page-title">', '</h1>');
                the_archive_description('<div class="archive-description">', '</div>');
                ?>
            </header>

            <?php
            /* Start the Loop */
            while (have_posts()):
                the_post(); // We can extract this into a template-part called content.php later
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
            echo '<p>No content found</p>';
        endif;
        ?>

    </main><!-- #main -->

    <?php get_sidebar(); ?>
</div><!-- .container -->

<?php
get_footer();
