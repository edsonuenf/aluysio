<?php
/**
 * The main template file
 */

get_header();
?>

<div class="container site-content">
    <main id="primary" class="site-main">

        <?php
        if ( have_posts() ) :

            if ( is_home() && ! is_front_page() ) :
                ?>
                <header>
                    <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
                </header>
                <?php
            endif;

            /* Start the Loop */
            while ( have_posts() ) :
                the_post();
                
                // We'll create a template-part for content later, but for now inline basics
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php
                        if ( is_singular() ) :
                            the_title( '<h1 class="entry-title">', '</h1>' );
                        else :
                            the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                        endif;
                        ?>
                    </header>

                    <div class="entry-content">
                        <?php
                        if ( is_singular() ) {
                            the_content();
                        } else {
                            the_excerpt();
                        }
                        ?>
                    </div>
                </article>
                <hr style="margin: 40px 0; border: 0; border-top: 1px solid var(--color-border-light);">
                <?php

            endwhile;

            the_posts_navigation();

        else :
            echo '<p>No content found</p>';

        endif;
        ?>

    </main><!-- #main -->

    <?php get_sidebar(); ?>
</div><!-- .container -->

<?php
get_footer();
