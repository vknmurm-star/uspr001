<?php get_header(); ?>

<section class="hero">
    <h1><?php _e('Управление строительных и проектных работ', 'uspr-modern'); ?></h1>
    <p><?php _e('Профессиональные услуги в сфере строительства, проектирования и экспертизы', 'uspr-modern'); ?></p>
</section>

<div class="content-area">
    <?php
    while (have_posts()) :
        the_post();
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
            <header class="entry-header">
                <h2 class="entry-title"><?php the_title(); ?></h2>
            </header>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
