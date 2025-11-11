<!-- Файл index.php — точка входа веб-приложения -->
<!-- Подключает файл шаблона заголовка (header) из текущей темы -->
<?php get_header(); ?>
<main class="main">
     <?php if (is_home()) : ?>
        <section class="page_item">
        <div class="page_item_content">
            <p>Добро пожаловать на сайт-помощник по настройке Windows!</p>
            <P>Здесь вы найдете пошаговые инструкции по:</p>
                <ul>
                    <li>1. Настройке операционной системы</li>
                    <br>
                    <li>2. Установке необходимых программ</li>
                    <br>
                    <li>3. Оптимизации работы Windows</li>
                </ul>
                <br>
                <p>Начните с базовых настроек и последовательно выполняйте все пункты.</p>
                <p>Удачи!</p>
        </div>
    </section>
       <?php endif; ?>
    <section class="content">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="content_item">  
                <!-- Заголовок -->
                <h2 class="content_item_title">
                    <!-- выводит постоянный адрес страницы или записи, к которой относится ссылка. -->
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2> 
                <!-- Информация поста -->
                <p>Опубликовано <?php the_time('F jS, Y'); ?></p>
                <p>Автор: <?php the_author(); ?></p>
                <p>Категория: <?php the_category(', '); ?></p>
                <!-- Контент -->   
                <?php the_excerpt(); ?>
            </div>
        <?php endwhile; endif;?>
    </section>
</main>
<!-- Подключает файл футера (подвала) сайта -->
<?php get_footer(); ?>
<!-- the_time('F jS, Y') -->
 <!-- функция WordPress выводит дату публикации
поста в указанном формате:
F: Название месяца прописью (например, January).
jS: День месяца с английским суффиксом
Y: Год в четырёхзначном формате (например, 2023). -->