<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- подключения стилевого файла -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/style.css?v=<?php echo time(); ?>">
     <!-- функция, для обновления версии автоматически -->
    <!-- вывод элементов в секции <head> текущей веб-страницы позволяет: Подключить стили и скрипты, необходимые для работы сайта. 
        Вывести мета-теги для описания сайта, ключевых слов, автора. -->
    <?php wp_head()?>
</head>
<body>
<header class="header_section">
    <img class="header_logo" src="<?php echo get_template_directory_uri(); ?>/image/win.jpg" alt="logo">
    
    <!-- Меню с страницами -->
    <div class="header_nav">
        <a href="<?php echo home_url(); ?>">Главная</a>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'header-menu',
            'menu_class' => 'header_nav_menu',
        ));
        ?>
    </div>
    <?php get_search_form(); ?>
</header>
    
    
