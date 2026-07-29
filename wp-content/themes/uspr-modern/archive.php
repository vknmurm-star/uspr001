<?php get_header(); ?>

<h1 class="entry-title" style="margin-bottom:1.5rem;">
    <?php
    if (is_category()) {
        single_cat_title();
    } elseif (is_tag()) {
        single_tag_title();
    } elseif (is_author()) {
        the_post();
        printf(__('Автор: %s', 'uspr-modern'), get_the_author());
        rewind_posts();
    } elseif (is_day()) {
        printf(__('День: %s', 'uspr-modern'), get_the_date());
    } elseif (is_month()) {
        printf(__('Месяц: %s', 'uspr-modern'), get_the_date('F Y'));
    } elseif (is_year()) {
        printf(__('Год: %s', 'uspr-modern'), get_the_date('Y'));
    } else {
        _e('Архив', 'uspr-modern');
    }
    ?>
</h1>

<div class="content-area has-sidebar">
    <div>
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
                    <header class="entry-header">
                        <h2 class="entry-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="entry-meta">
                            <time datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date(); ?>
                            </time>
                        </div>
                    </header>
                    <div class="entry-content">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p><?php _e('Записей не найдено.', 'uspr-modern'); ?></p>
        <?php endif; ?>
    </div>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
