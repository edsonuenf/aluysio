<?php
/**
 * The template for displaying the footer
 */
?>

<footer id="colophon" class="site-footer">

    <!-- Footer Widgets (if we add them later) -->
    <div class="footer-widgets container">
        <!-- Placeholder for footer widgets -->
    </div>

    <!-- Site Info / Copyright -->
    <div class="site-info-bar">
        <div class="container">
            <div class="site-info">
                <?php
                $footer_text = get_theme_mod('folha_footer_text', 'Folha da Manhã - Todos os direitos reservados.');
                echo esc_html($footer_text);
                ?>
                <span class="sep"> | </span>
                <?php printf(esc_html__('Theme: %s by %s.', 'folha-opiniao-lite'), 'FolhaOpiniao', 'Edson'); ?>
            </div><!-- .site-info -->
        </div>
    </div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>