<?php
/**
 * The main template file
 *
 * @package Power_Motors
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="content-area">
        <div class="pm-container">
            
            <?php if (have_posts()) : ?>
                
                <?php if (is_home() && !is_front_page()) : ?>
                    <header class="page-header">
                        <h1 class="page-title"><?php single_post_title(); ?></h1>
                    </header>
                <?php endif; ?>
                
                <div class="posts-grid">
                    <?php
                    while (have_posts()) :
                        the_post();
                        ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-card-thumbnail">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-card-content">
                                <header class="entry-header">
                                    <?php the_title('<h2 class="post-card-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                                </header>
                                
                                <div class="entry-meta">
                                    <span class="posted-on">
                                        <time datetime="<?php echo get_the_date('c'); ?>">
                                            <?php echo get_the_date(); ?>
                                        </time>
                                    </span>
                                    <span class="byline">
                                        <?php esc_html_e('作者:', 'power-motors'); ?> 
                                        <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                                            <?php the_author(); ?>
                                        </a>
                                    </span>
                                </div>
                                
                                <div class="entry-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <a href="<?php the_permalink(); ?>" class="pm-btn pm-btn-outline">
                                    <?php esc_html_e('阅读更多', 'power-motors'); ?>
                                </a>
                            </div>
                        </article>
                        
                    <?php endwhile; ?>
                </div>
                
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('上一页', 'power-motors'),
                    'next_text' => __('下一页', 'power-motors'),
                ));
                ?>
                
            else :
                ?>
                
                <section class="no-results not-found">
                    <header class="page-header">
                        <h1 class="page-title"><?php esc_html_e('未找到内容', 'power-motors'); ?></h1>
                    </header>
                    
                    <div class="page-content">
                        <?php if (is_home() && current_user_can('publish_posts')) : ?>
                            <p><?php printf(wp_kses(__('准备好发布您的第一篇文章了吗？<a href="%1$s">开始写文章</a>', 'power-motors'), array('a' => array('href' => array()))), esc_url(admin_url('post-new.php'))); ?></p>
                        <?php elseif (is_search()) : ?>
                            <p><?php esc_html_e('抱歉，没有找到您搜索的内容。请尝试其他关键词。', 'power-motors'); ?></p>
                            <?php get_search_form(); ?>
                        <?php else : ?>
                            <p><?php esc_html_e('看起来您找不到您想要的内容。也许搜索会有所帮助？', 'power-motors'); ?></p>
                            <?php get_search_form(); ?>
                        <?php endif; ?>
                    </div>
                </section>
                
            <?php endif; ?>
            
        </div>
    </div>
</main>

<?php
get_footer();
