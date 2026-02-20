<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> Malte Hübner</p>
    <?php
    wp_nav_menu([
        'theme_location' => 'footer',
        'container'      => false,
        'menu_class'     => 'footer-links',
        'fallback_cb'    => false,
        'depth'          => 1,
    ]);
    ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
