<?php get_header(); ?>

<div class="container"> <!-- Или твой класс-обертка -->
    <main class="site-main">
        <?php 
        if ( have_posts() ) : 
            while ( have_posts() ) : the_post(); 
        ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <!-- Заголовок -->
                <h1 class="entry-title"><?php the_title(); ?></h1>

                <!-- Картинка (если есть) -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <!-- Текст статьи -->
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php 
            endwhile; 
        endif; 
        ?>
    </main>
</div>

<?php get_footer(); ?>