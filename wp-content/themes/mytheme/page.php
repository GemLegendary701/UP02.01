<!-- Отображение статичных страниц -->
<?php get_header(); ?>
<main class="main_page">
    <section class="page_item">
         <!-- have_posts() проверяет, имеются ли посты,доступные для вывода на текущей странице -->
         <!-- the_post() устанавливает текущую запись (пост или страницу) в качестве активной -->
        <?php while (have_posts()) : the_post(); ?>
            <div class="page_item_content" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1 class="page_item_title"><?php the_title(); ?></h1>    
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </section>
</main>
<?php get_footer(); ?>