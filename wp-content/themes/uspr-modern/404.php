<?php get_header(); ?>

<div class="error-404">
    <h1>404</h1>
    <p><?php _e('Страница не найдена.', 'uspr-modern'); ?></p>
    <p>
        <a href="<?php echo home_url('/'); ?>">
            <?php _e('Вернуться на главную', 'uspr-modern'); ?>
        </a>
    </p>
</div>

<?php get_footer(); ?>
