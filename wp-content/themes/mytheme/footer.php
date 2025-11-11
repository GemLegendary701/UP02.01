<footer class="footer_section">
    <div class="footer_categories">
        <h4>Категории</h4>
        <?php 
        $categories = get_categories(array());
        foreach($categories as $category) {
            echo '<a href="'.get_category_link($category->term_id).'">'.$category->name.'</a>';
        }
        ?>
    </div>
    <div class="footer_copyright">
       @ 2025 Admin227@mail.ru Все права защищены.
    </div>
</footer>