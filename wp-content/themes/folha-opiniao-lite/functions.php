<?php
/**
 * FolhaOpiniao Lite functions and definitions
 */

if (!function_exists('folha_lite_setup')):
    function folha_lite_setup()
    {
        // Add default posts and comments RSS feed links to head.
        add_theme_support('automatic-feed-links');

        // Let WordPress manage the document title.
        add_theme_support('title-tag');

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support('post-thumbnails');

        // Logo support
        add_theme_support('custom-logo', array(
            'height' => 100,
            'width' => 300,
            'flex-width' => true,
            'flex-height' => true,
        ));

        // HTML5 support
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ));

        // Register navigations
        register_nav_menus(array(
            'menu-1' => esc_html__('Primary', 'folha-opiniao-lite'),
            'top-bar' => esc_html__('Top Bar', 'folha-opiniao-lite'),
        ));
    }
endif;
add_action('after_setup_theme', 'folha_lite_setup');

/**
 * Enqueue scripts and styles.
 */
function folha_lite_scripts()
{
    // Enqueue Google Fonts (Roboto & Lato) - preconnect for performance
    wp_enqueue_style('folha-google-fonts', 'https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Roboto:wght@400;700&display=swap', array(), null);

    // Enqueue main stylesheet
    wp_enqueue_style('folha-lite-style', get_stylesheet_uri(), array(), '1.0.0');

    // Enqueue comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'folha_lite_scripts');

/**
 * Customizer Settings.
 */
function folha_lite_customize_register($wp_customize)
{
    // 1. Editorial Title Section
    $wp_customize->add_section('folha_header_options', array(
        'title' => __('Opções do Cabeçalho', 'folha-opiniao-lite'),
        'priority' => 30,
    ));

    // Setting: Editorial Title (e.g., "Opiniões")
    $wp_customize->add_setting('folha_editorial_title', array(
        'default' => 'Opiniões',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('folha_editorial_title', array(
        'label' => __('Título Editorial', 'folha-opiniao-lite'),
        'section' => 'folha_header_options',
        'type' => 'text',
    ));

    // Setting: Profile Image URL
    $wp_customize->add_setting('folha_header_profile_img', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'folha_header_profile_img', array(
        'label' => __('Imagem de Perfil (Cabeçalho)', 'folha-opiniao-lite'),
        'section' => 'folha_header_options',
    )));

    // Setting: Author Name (e.g., "Por Aluysio Abreu")
    $wp_customize->add_setting('folha_header_author_name', array(
        'default' => 'Por Aluysio Abreu',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('folha_header_author_name', array(
        'label' => __('Nome do Autor', 'folha-opiniao-lite'),
        'section' => 'folha_header_options',
        'type' => 'text',
    ));

    // Setting: Network Logo (Folha Blogs)
    $wp_customize->add_setting('folha_header_network_logo', array(
        'default' => get_template_directory_uri() . '/assets/folha-blogs.png',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'folha_header_network_logo', array(
        'label' => __('Logo da Rede (Topo Direito)', 'folha-opiniao-lite'),
        'section' => 'folha_header_options',
    )));

    // Social Media Section
    $wp_customize->add_section('folha_social_options', array(
        'title' => __('Redes Sociais', 'folha-opiniao-lite'),
        'priority' => 35,
    ));

    $social_networks = array('facebook', 'twitter', 'instagram');
    foreach ($social_networks as $network) {
        $wp_customize->add_setting("folha_social_{$network}", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control("folha_social_{$network}", array(
            'label' => ucfirst($network) . ' URL',
            'section' => 'folha_social_options',
            'type' => 'url',
        ));
    }

    // 2. Footer Options
    $wp_customize->add_section('folha_footer_options', array(
        'title' => __('Opções do Rodapé', 'folha-opiniao-lite'),
        'priority' => 120,
    ));

    // Setting: Footer Text
    $wp_customize->add_setting('folha_footer_text', array(
        'default' => 'Folha da Manhã - Todos os direitos reservados.',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('folha_footer_text', array(
        'label' => __('Texto de Copyright', 'folha-opiniao-lite'),
        'section' => 'folha_footer_options',
        'type' => 'text',
    ));
}
add_action('customize_register', 'folha_lite_customize_register');

/**
 * Register Widget Area (Sidebar).
 */
function folha_lite_widgets_init()
{
    register_sidebar(array(
        'name' => esc_html__('Main Sidebar', 'folha-opiniao-lite'),
        'id' => 'sidebar-1',
        'description' => esc_html__('Add widgets here.', 'folha-opiniao-lite'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'folha_lite_widgets_init');
