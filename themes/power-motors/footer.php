    </div><!-- #content -->
    
    <footer id="colophon" class="site-footer">
        <div class="pm-container">
            <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
                <div class="footer-widgets">
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-1'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-2'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-3'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <div class="footer-widgets">
                    <div class="footer-widget-area">
                        <h4 class="footer-widget-title"><?php esc_html_e('关于我们', 'power-motors'); ?></h4>
                        <p><?php esc_html_e('Power Motors 是一家专业销售各类动力电机的电商平台，提供高品质的电机产品和专业的技术服务。', 'power-motors'); ?></p>
                    </div>
                    
                    <div class="footer-widget-area">
                        <h4 class="footer-widget-title"><?php esc_html_e('快速链接', 'power-motors'); ?></h4>
                        <ul>
                            <li><a href="<?php echo esc_url(home_url('/products')); ?>"><?php esc_html_e('产品中心', 'power-motors'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/about')); ?>"><?php esc_html_e('关于我们', 'power-motors'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('联系我们', 'power-motors'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/faq')); ?>"><?php esc_html_e('常见问题', 'power-motors'); ?></a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-widget-area">
                        <h4 class="footer-widget-title"><?php esc_html_e('联系方式', 'power-motors'); ?></h4>
                        <ul>
                            <li><?php esc_html_e('地址: 某某市某某区某某路123号', 'power-motors'); ?></li>
                            <li><?php esc_html_e('电话: 400-888-8888', 'power-motors'); ?></li>
                            <li><?php esc_html_e('邮箱: info@powermotors.com', 'power-motors'); ?></li>
                            <li><?php esc_html_e('工作时间: 周一至周六 9:00-18:00', 'power-motors'); ?></li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('保留所有权利。', 'power-motors'); ?></p>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
