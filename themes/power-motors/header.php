<?php
/**
 * The header for our theme
 *
 * @package Power_Motors
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e('跳转到内容', 'power-motors'); ?>
    </a>
    
    <header id="masthead" class="site-header">
        <div class="header-top">
            <div class="pm-container">
                <div class="header-top-content">
                    <span><?php esc_html_e('欢迎来到动力电机商城', 'power-motors'); ?></span>
                    <div class="header-contact">
                        <span><?php esc_html_e('客服热线:', 'power-motors'); ?> 400-888-8888</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="pm-container">
                <div class="header-content">
                    <div class="site-logo">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="custom-logo-link">
                                <span class="site-title"><?php bloginfo('name'); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    
                    <nav id="site-navigation" class="main-navigation">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'container'      => false,
                            'fallback_cb'    => function() {
                                echo '<ul id="primary-menu"><li><a href="' . admin_url('nav-menus.php') . '">添加菜单</a></li></ul>';
                            },
                        ));
                        ?>
                    </nav>
                    
                    <div class="header-actions">
                        <?php if (class_exists('WooCommerce')) : ?>
                            <a href="<?php echo wc_get_cart_url(); ?>" class="cart-link" title="<?php esc_attr_e('查看购物车', 'power-motors'); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <div id="content" class="site-content">
