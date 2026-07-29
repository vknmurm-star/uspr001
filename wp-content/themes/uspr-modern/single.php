<?php get_header(); ?>

<div class="breadcrumbs">
    <a href="<?php echo home_url('/'); ?>"><?php _e('Главная', 'uspr-modern'); ?></a>
    <span class="sep"> / </span>
    <?php
    $categories = get_the_category();
    if (!empty($categories)) {
        echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '">' .
             esc_html($categories[0]->name) . '</a><span class="sep"> / </span>';
    }
    ?>
    <span class="current"><?php the_title(); ?></span>
</div>

<div class="content-area has-sidebar">
    <?php
    while (have_posts()) :
        the_post();
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
            <header class="entry-header">
                <h1 class="entry-title"><?php the_title(); ?></h1>
                <div class="entry-meta">
                    <time datetime="<?php echo get_the_date('c'); ?>">
                        <?php echo get_the_date(); ?>
                    </time>
                </div>
            </header>
            <div class="entry-content">
                <?php the_content(); ?>
                <?php wp_link_pages(); ?>
            </div>
        </article>
    <?php endwhile; ?>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
