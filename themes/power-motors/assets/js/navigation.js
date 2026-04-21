/**
 * Navigation JavaScript for Power Motors Theme
 */
(function() {
    'use strict';
    
    // 移动端菜单
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#site-navigation');
    
    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', function() {
            navigation.classList.toggle('toggled');
            this.classList.toggle('toggled');
            
            if (this.classList.contains('toggled')) {
                this.setAttribute('aria-expanded', 'true');
                navigation.setAttribute('aria-expanded', 'true');
            } else {
                this.setAttribute('aria-expanded', 'false');
                navigation.setAttribute('aria-expanded', 'false');
            }
        });
    }
    
    // 键盘导航支持
    const focusableElements = navigation ? navigation.querySelectorAll('a, button, input, select, textarea') : [];
    
    if (focusableElements.length > 0) {
        focusableElements.forEach(element => {
            element.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    // 确保键盘导航正常工作
                }
            });
        });
    }
    
})();
