<!-- добавлять пользовательские функции, крючки и фильтры для настройки темы и сайта.
  Он находится в папке активной темы вместе с другими файлами темы. -->
 <?php
//  подключить все созданные файлы
  function theme_files() {
    // подключение файла с помощью функции директории.
    wp_register_style('theme_reset', get_template_directory_uri() . '/css/reset.css', array(), filemtime(get_template_directory() . '/css/reset.css'));
    wp_enqueue_style('theme_reset');

    wp_register_style('theme_main', get_template_directory_uri() . '/css/main.css', array('theme_reset'), filemtime(get_template_directory() . '/css/main.css'));
    wp_enqueue_style('theme_main');

    wp_register_script('theme_script', get_template_directory_uri() . '/js/main.js', array(), filemtime(get_template_directory() . '/js/main.js'));
    wp_enqueue_script('theme_script');
  }
// привязывает пользовательскую функцию к определённому действию
add_action('wp_enqueue_scripts', 'theme_files', 1);

function custom_excerpt_lenght($lenght){
  // первые 20 слов
  return 20; 
}
add_filter('excerpt_lenght', 'custom_excerpt_lenght', 999);
?>
<!-- wp_enqueue_scripts позволяет контролировать загрузку скриптов и стилей на страницы сайт -->