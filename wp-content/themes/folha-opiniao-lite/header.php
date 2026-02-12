<?php
/**
 * The header for our theme
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary">
            <?php esc_html_e('Skip to content', 'folha-opiniao-lite'); ?>
        </a>

        <!-- Top Bar (Date & Links) -->
        <div class="top-bar">
            <div class="container top-bar-inner">

                <!-- Col 1: Date -->
                <div class="top-col date-col">
                    <span class="date-display">
                        Campos dos Goytacazes, <?php echo date_i18n('d/m/Y'); ?>
                    </span>
                </div>

                <!-- Right Group: Links + Social -->
                <div class="top-bar-right">
                    <!-- Col 2: Fale Conosco -->
                    <div class="top-col link-col">
                        <a href="<?php echo esc_url(get_theme_mod('folha_top_bar_contact_url', '#')); ?>">Fale
                            conosco</a>
                    </div>

                    <!-- Col 3: Anuncie -->
                    <div class="top-col link-col">
                        <a href="<?php echo esc_url(get_theme_mod('folha_top_bar_advertise_url', '#')); ?>">Anuncie</a>
                    </div>

                    <!-- Col 4: Social Icons -->
                    <div class="top-col social-col">
                        <div class="top-socials">
                            <?php
                            $social_networks = array('facebook', 'twitter', 'instagram');
                            foreach ($social_networks as $network) {
                                $url = get_theme_mod("folha_social_{$network}");
                                if ($url) {
                                    echo '<a href="' . esc_url($url) . '" class="social-icon-sm ' . esc_attr($network) . '" target="_blank" rel="noopener noreferrer"></a>';
                                } else {
                                    // Fallback for visual verification if empty, user can remove logic later
                                    echo '<a href="#" class="social-icon-sm ' . esc_attr($network) . '"></a>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <header id="masthead" class="site-header">
            <div class="container header-grid">

                <!-- Area 1: Logo or Site Title (Left) -->
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()):
                        the_custom_logo();
                    else:
                        ?>
                        <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                <?php bloginfo('name'); ?>
                            </a></h1>
                        <?php
                    endif;
                    ?>
                </div><!-- .site-branding -->

                <!-- Area 2: Main Editorial Title (Center) -->
                <div class="editorial-title">
                    <h2>
                        <?php echo get_theme_mod('folha_editorial_title', 'Opiniões'); ?>
                    </h2>
                </div>

                <!-- Area 3: Profile/Author (Right) -->
                <div class="header-profile">
                    <?php
                    $profile_img = get_theme_mod('folha_header_profile_img');
                    if ($profile_img): ?>
                        <img src="<?php echo esc_url($profile_img); ?>" alt="Perfil do Autor" class="profile-avatar">
                    <?php endif; ?>
                </div>

            </div><!-- .container -->

            <!-- Blue Separator Line -->
            <div class="header-separator"></div>

        </header><!-- #masthead -->