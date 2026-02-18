<?php

/**
 * Настройка темы и подключение ресурсов
 */
function aimar_theme_setup() {
    // Поддержка HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));

    // Регистрация меню
    register_nav_menus(array(
        'primary' => __('Главное меню', 'aimar'),
    ));

    // Поддержка миниатюр
    add_theme_support('post-thumbnails');

    // Автоматический тег <title>
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'aimar_theme_setup');

/**
 * Подключение стилей и скриптов
 */
function aimar_enqueue_scripts() {
    // Основной CSS
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/css/index.css',
        array(),
        '1.0'
    );

    // Стили для статей
    wp_enqueue_style(
        'statia-style',
        get_template_directory_uri() . '/css/statia.css',
        array('main-style'),
        '1.0'
    );

    // Дополнительный CSS (vseii)
    wp_enqueue_style(
        'vseii-style',
        get_template_directory_uri() . '/css/vseii.css',
        array(),
        '1.0'
    );

    // JS
    wp_enqueue_script(
        'main-script',
        get_template_directory_uri() . '/js/index.js',
        array(),
        '1.0',
        true
    );

    // Передаём URL темы в JavaScript
    wp_localize_script('main-script', 'aimarData', array(
        'themeUrl' => get_template_directory_uri()
    ));
}
add_action('wp_enqueue_scripts', 'aimar_enqueue_scripts');

/* =========================================
   1. РЕГИСТРАЦИЯ ТИПА ЗАПИСИ "ВСЕ ИИ"
   ========================================= */
function aimar_register_reviews_cpt() {
    $labels = array(
        'name'               => 'Все ИИ',
        'singular_name'      => 'ИИ Сервис',
        'menu_name'          => 'Все ИИ',
        'add_new'            => 'Добавить ИИ',
        'add_new_item'       => 'Добавить новый ИИ сервис',
        'edit_item'          => 'Редактировать ИИ',
        'new_item'           => 'Новый ИИ',
        'view_item'          => 'Посмотреть ИИ',
        'search_items'       => 'Искать ИИ',
        'not_found'          => 'ИИ не найдено',
        'not_found_in_trash' => 'В корзине ИИ не найдено',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'show_in_menu'       => true,
        'show_in_admin_bar'  => true,
        'menu_icon'          => 'dashicons-ai', // Иконка (если не отобразится, поставь dashicons-star-filled)
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'comments'),
        'rewrite'            => array('slug' => 'ai-reviews'), 
        // ⛔ УБРАЛИ 'taxonomies' => array('category', 'post_tag'), чтобы не было Рубрик и Меток
    );

    register_post_type('reviews', $args);
}
add_action('init', 'aimar_register_reviews_cpt');

/* =========================================
   РЕГИСТРАЦИЯ ТАКСОНОМИЙ ДЛЯ ОБЗОРОВ (REVIEWS)
   ========================================= */
   function aimar_register_reviews_taxonomies() {
    
    // 1. Таксономия "Категории" (reviews_category)
    $labels_cat = array(
        'name'              => 'Категории',
        'singular_name'     => 'Категория',
        'menu_name'         => 'Категории',
        'search_items'      => 'Искать категории',
        'all_items'         => 'Все категории',
        'edit_item'         => 'Редактировать категорию',
        'update_item'       => 'Обновить категорию',
        'add_new_item'      => 'Добавить новую категорию',
    );
    register_taxonomy('reviews_category', array('reviews'), array(
        'hierarchical'      => true,
        'labels'            => $labels_cat,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'ai-category'),
        'show_in_rest'      => true,
    ));

    // 2. Таксономия "Тип" (Бесплатные, Платные...)
    $labels_type = array(
        'name'              => 'Тип',
        'singular_name'     => 'Тип',
        'menu_name'         => 'Тип',
        'search_items'      => 'Искать типы',
        'all_items'         => 'Все типы',
        'edit_item'         => 'Редактировать тип',
        'update_item'       => 'Обновить тип',
        'add_new_item'      => 'Добавить новый тип',
    );
    register_taxonomy('type', array('reviews'), array(
        'hierarchical'      => false,
        'labels'            => $labels_type,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'type'),
        'show_in_rest'      => true,
    ));

    // 3. Таксономия "Роли" (для кого этот ИИ)
    $labels_role = array(
        'name'              => 'Роли',
        'singular_name'     => 'Роль',
        'menu_name'         => 'Роли',
        'search_items'      => 'Искать роли',
        'all_items'         => 'Все роли',
        'edit_item'         => 'Редактировать роль',
        'update_item'       => 'Обновить роль',
        'add_new_item'      => 'Добавить новую роль',
    );
    register_taxonomy('role', array('reviews'), array(
        'hierarchical'      => true,
        'labels'            => $labels_role,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'role'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'aimar_register_reviews_taxonomies', 0);