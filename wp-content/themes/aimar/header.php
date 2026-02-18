<?php
/**
 * Header шаблон
 *
 * @package aimar
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title(); ?></title>
    <?php wp_head(); ?>
</head>
<body>
    <!-- реклама 1 -->
    <section id="top-banner" class="top-banner">
        <img
          src="<?php echo get_template_directory_uri(); ?>/img/banner/header-реклама.png"
          alt="Advertisement"
          class="banner-img"
        />
    </section>
    
    <!-- Header -->
    <section id="header">
        <header class="site-header">
            <div class="container header-content">
                <div class="logo-area">
                    <!--merged image-->
                    <div class="logo-wrapper">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/img/logo/logo.svg"
                          class="logo-part"
                          alt="Logo Part"
                        />
                    </div>
                </div>

                <div class="vertical-divider"></div>

                <nav class="main-nav">
                    <?php
                    // Динамическое меню WordPress
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'main-nav',
                        'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'fallback_cb' => false
                    ));
                    ?>
                </nav>

                <div class="header-actions">
                    <div class="icon-group">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icons/tg-header.svg" alt="AI Assistant" />
                    </div>
                    <div class="icon-group">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icons/ai-bot.svg" alt="AI Assistant" />
                    </div>
                    <div class="icon-group">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icons/search.svg" alt="Search" />
                    </div>
                </div>
            </div>
        </header>
    </section>
    
