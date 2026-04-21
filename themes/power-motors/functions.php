<?php
/**
 * Power Motors Theme functions and definitions
 *
 * @package Power_Motors
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// 定义主题常量
define('POWER_MOTORS_VERSION', '1.0.0');
define('POWER_MOTORS_DIR', get_template_directory());
define('POWER_MOTORS_URI', get_template_directory_uri());

/**
 * 主题设置
 */
function power_motors_setup() {
    // 支持标题标签
    add_theme_support('title-tag');
    
    // 支持缩略图
    add_theme_support('post-thumbnails');
    
    // 支持自定义-logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // 注册菜单位置
    register_nav_menus(array(
        'primary'   => __('主导航', 'power-motors'),
        'footer'    => __('底部导航', 'power-motors'),
        'mobile'    => __('移动端导航', 'power-motors'),
    ));
    
    // 支持自动加载链接
    add_theme_support('automatic-feed-links');
    
    // 支持编辑器样式
    add_theme_support('editor-styles');
    
    // 支持宽对齐
    add_theme_support('align-wide');
    
    // 支持自定义背景
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));
    
    // 支持自定义页眉
    add_theme_support('custom-header', array(
        'default-image' => '',
        'header-text'   => false,
        'flex-width'    => true,
        'flex-height'    => true,
    ));
    
    // 支持响应式嵌入
    add_theme_support('responsive-embeds');
    
    // 添加编辑器样式表
    add_editor_style('assets/css/editor-style.css');
}
add_action('after_setup_theme', 'power_motors_setup');

/**
 * 设置内容宽度
 */
if (!isset($content_width)) {
    $content_width = 1200;
}

/**
 * 注册小工具区域
 */
function power_motors_widgets_init() {
    register_sidebar(array(
        'name'          => __('主侧边栏', 'power-motors'),
        'id'            => 'sidebar-main',
        'description'   => __('添加小工具到这里', 'power-motors'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('底部小工具区域 1', 'power-motors'),
        'id'            => 'footer-1',
        'description'   => __('底部第一列小工具', 'power-motors'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('底部小工具区域 2', 'power-motors'),
        'id'            => 'footer-2',
        'description'   => __('底部第二列小工具', 'power-motors'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('底部小工具区域 3', 'power-motors'),
        'id'            => 'footer-3',
        'description'   => __('底部第三列小工具', 'power-motors'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'power_motors_widgets_init');

/**
 * 加载主题样式和脚本
 */
function power_motors_scripts() {
    // 主样式表
    wp_enqueue_style(
        'power-motors-style',
        get_stylesheet_uri(),
        array(),
        POWER_MOTORS_VERSION
    );
    
    // 主题主脚本
    wp_enqueue_script(
        'power-motors-main',
        POWER_MOTORS_URI . '/assets/js/main.js',
        array('jquery'),
        POWER_MOTORS_VERSION,
        true
    );
    
    // 导航脚本
    wp_enqueue_script(
        'power-motors-navigation',
        POWER_MOTORS_URI . '/assets/js/navigation.js',
        array(),
        POWER_MOTORS_VERSION,
        true
    );
    
    // 条件注释为IE8及以下
    wp_enqueue_script(
        'html5shiv',
        POWER_MOTORS_URI . '/assets/js/html5shiv.min.js',
        array(),
        '3.7.3'
    );
    wp_script_add_data('html5shiv', 'conditional', 'lt IE 9');
    
    // 回复评论脚本
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'power_motors_scripts');

/**
 * 添加自定义块样式
 */
function power_motors_block_styles() {
    // 注册块样式
    register_block_style('core/button', array(
        'name'  => 'rounded',
        'label' => __('圆角按钮', 'power-motors'),
    ));
}
add_action('init', 'power_motors_block_styles');

/**
 * 自定义评论回调
 */
function power_motors_comment_callback($comment, $args, $depth) {
    $tag = ('div' === $args['style']) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class(empty($args['has_children']) ? '' : 'parent'); ?>>
    <article id="comment-body-<?php comment_ID(); ?>" class="comment">
        <div class="comment-author vcard">
            <?php if (0 !== $args['avatar_size']) echo get_avatar($comment, $args['avatar_size']); ?>
        </div>
        <div class="comment-content">
            <div class="comment-meta">
                <?php printf(__('<cite class="fn">%s</cite>'), get_comment_author_link()); ?>
                <div class="comment-metadata">
                    <a href="<?php echo esc_url(get_comment_link($comment->comment_ID)); ?>">
                        <time datetime="<?php comment_time('c'); ?>">
                            <?php printf(__('%1$s at %2$s', 'power-motors'), get_comment_date(), get_comment_time()); ?>
                        </time>
                    </a>
                </div>
            </div>
            <?php if ('0' === $comment->comment_approved) : ?>
                <p class="comment-awaiting-moderation"><?php _e('您的评论正在等待审核。', 'power-motors'); ?></p>
            <?php endif; ?>
            <div class="comment-text"><?php comment_text(); ?></div>
            <div class="reply">
                <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
            </div>
        </div>
    </article>
    <?php
}

/**
 * 获取页面标题
 */
function power_motors_get_page_title() {
    if (is_home()) {
        return get_bloginfo('name') . ' - ' . get_bloginfo('description');
    } elseif (is_singular()) {
        return get_the_title() . ' - ' . get_bloginfo('name');
    } elseif (is_category() || is_tax()) {
        return single_term_title('', false) . ' - ' . get_bloginfo('name');
    } elseif (is_search()) {
        return sprintf(__('搜索结果: %s', 'power-motors'), get_search_query()) . ' - ' . get_bloginfo('name');
    } elseif (is_404()) {
        return __('页面未找到', 'power-motors') . ' - ' . get_bloginfo('name');
    } else {
        return get_bloginfo('name');
    }
}
