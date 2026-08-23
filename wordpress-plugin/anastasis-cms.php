<?php
/**
 * Plugin Name: Anastasis CMS
 * Plugin URI: https://anastasis.by
 * Description: CMS система для управления новостями и контентом сайта Анастасис
 * Version: 1.0.0
 * Author: Anastasis Team
 * Author URI: https://anastasis.by
 * Text Domain: anastasis-cms
 * Domain Path: /languages
 */

// Защита от прямого доступа
if (!defined('ABSPATH')) {
    exit;
}

// Основной класс плагина
class Anastasis_CMS {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Инициализация плагина
        add_action('init', array($this, 'init'));
        
        // Регистрация Custom Post Types
        add_action('init', array($this, 'register_news_post_type'));
        add_action('init', array($this, 'register_events_post_type'));
        
        // Регистрация REST API
        add_action('rest_api_init', array($this, 'register_rest_api'));
        
        // Загрузка текстового домена для переводов
        add_action('plugins_loaded', array($this, 'load_textdomain'));
    }
    
    /**
     * Инициализация плагина
     */
    public function init() {
        // Код инициализации
    }
    
    /**
     * Регистрация Custom Post Type "Новости"
     */
    public function register_news_post_type() {
        $labels = array(
            'name'               => 'Новости',
            'singular_name'      => 'Новость',
            'menu_name'          => 'Новости',
            'add_new'            => 'Добавить новость',
            'add_new_item'       => 'Добавить новость',
            'edit_item'          => 'Редактировать новость',
            'new_item'           => 'Новая новость',
            'view_item'          => 'Просмотреть новость',
            'search_items'       => 'Поиск новостей',
            'not_found'          => 'Новости не найдены',
            'not_found_in_trash' => 'Новости в корзине не найдены',
            'all_items'          => 'Все новости',
            'featured_image'     => 'Главное изображение',
            'set_featured_image' => 'Установить главное изображение',
            'remove_featured_image' => 'Удалить главное изображение',
            'use_featured_image' => 'Использовать главное изображение',
        );
        
        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'publicly_queryable'  => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'query_var'           => true,
            'rewrite'             => array('slug' => 'news'),
            'capability_type'     => 'post',
            'has_archive'         => false,
            'hierarchical'        => false,
            'menu_position'       => 5,
            'menu_icon'           => 'dashicons-admin-post',
            'supports'            => array('title', 'editor', 'thumbnail', 'excerpt'),
            'show_in_rest'        => true,
        );
        
        register_post_type('news', $args);
        
        // Регистрация таксономии для галереи (если нужна)
        register_taxonomy('news_category', 'news', array(
            'label' => 'Категории новостей',
            'rewrite' => array('slug' => 'news-category'),
            'hierarchical' => true,
            'show_in_rest' => true,
        ));
    }
    
    /**
     * Регистрация Custom Post Type "Мероприятия"
     */
    public function register_events_post_type() {
        $labels = array(
            'name'               => 'Мероприятия',
            'singular_name'      => 'Мероприятие',
            'menu_name'          => 'Мероприятия',
            'add_new'            => 'Добавить мероприятие',
            'add_new_item'       => 'Добавить мероприятие',
            'edit_item'          => 'Редактировать мероприятие',
            'new_item'           => 'Новое мероприятие',
            'view_item'          => 'Просмотреть мероприятие',
            'search_items'       => 'Поиск мероприятий',
            'not_found'          => 'Мероприятия не найдены',
            'not_found_in_trash' => 'Мероприятия в корзине не найдены',
            'all_items'          => 'Все мероприятия',
            'featured_image'     => 'Главное изображение',
            'set_featured_image' => 'Установить главное изображение',
            'remove_featured_image' => 'Удалить главное изображение',
            'use_featured_image' => 'Использовать главное изображение',
        );
        
        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'publicly_queryable'  => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'query_var'           => true,
            'rewrite'             => array('slug' => 'events'),
            'capability_type'     => 'post',
            'has_archive'         => false,
            'hierarchical'        => false,
            'menu_position'       => 6,
            'menu_icon'           => 'dashicons-calendar',
            'supports'            => array('title', 'editor', 'thumbnail', 'excerpt'),
            'show_in_rest'        => true,
        );
        
        register_post_type('events', $args);
        
        // Регистрация таксономии для категорий мероприятий
        register_taxonomy('events_category', 'events', array(
            'label' => 'Категории мероприятий',
            'rewrite' => array('slug' => 'events-category'),
            'hierarchical' => true,
            'show_in_rest' => true,
        ));
    }
    
    /**
     * Регистрация REST API
     */
    public function register_rest_api() {
        // Регистрация endpoint для списка новостей
        register_rest_route('anastasis/v1', '/news', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_latest_news'),
            'permission_callback' => '__return_true',
        ));
        
        // Регистрация endpoint для отдельной новости
        register_rest_route('anastasis/v1', '/news/(?P<id>[\w-]+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_single_news'),
            'permission_callback' => '__return_true',
        ));
        
        // Регистрация endpoint для списка мероприятий
        register_rest_route('anastasis/v1', '/events', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_latest_events'),
            'permission_callback' => '__return_true',
        ));
        
        // Регистрация endpoint для отдельного мероприятия
        register_rest_route('anastasis/v1', '/events/(?P<id>[\w-]+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_single_event'),
            'permission_callback' => '__return_true',
        ));
    }
    
    /**
     * Получение последних 3 новостей
     */
    public function get_latest_news($request) {
        $args = array(
            'post_type' => 'news',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
        );
        
        $query = new WP_Query($args);
        $news = array();
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                
                $news_item = array(
                    'id' => $post_id,
                    'slug' => get_post_field('post_name', $post_id),
                    'title' => get_the_title(),
                    'excerpt' => get_the_excerpt(),
                    'date' => get_the_date('Y-m-d H:i:s'),
                    'image' => get_the_post_thumbnail_url($post_id, 'large'),
                    'link' => get_permalink($post_id),
                );
                
                $news[] = $news_item;
            }
            wp_reset_postdata();
        }
        
        return rest_ensure_response($news);
    }
    
    /**
     * Получение отдельной новости с навигацией
     */
    public function get_single_news($request) {
        $identifier = $request->get_param('id');
        
        // Поиск по ID или slug
        $post = get_post_by_slug_or_id($identifier, 'news');
        
        if (!$post || $post->post_status !== 'publish') {
            return new WP_Error('news_not_found', 'Новость не найдена', array('status' => 404));
        }
        
        // Получение галереи изображений
        $gallery = $this->get_news_gallery($post->ID);
        
        // Получение предыдущей и следующей новости
        $navigation = $this->get_news_navigation($post->ID);
        
        $news_data = array(
            'id' => $post->ID,
            'slug' => $post->post_name,
            'title' => $post->post_title,
            'date' => get_the_date('Y-m-d H:i:s', $post->ID),
            'content' => apply_filters('the_content', $post->post_content),
            'main_image' => get_the_post_thumbnail_url($post->ID, 'large'),
            'gallery' => $gallery,
            'video' => get_post_meta($post->ID, 'news_video', true),
            'previous' => $navigation['previous'],
            'next' => $navigation['next'],
        );
        
        return rest_ensure_response($news_data);
    }
    
    /**
     * Получение последних мероприятий
     */
    public function get_latest_events($request) {
        $args = array(
            'post_type' => 'events',
            'posts_per_page' => -1, // Все мероприятия
            'post_status' => 'publish',
            'orderby' => 'meta_value',
            'meta_key' => 'event_date',
            'order' => 'ASC',
        );
        
        $query = new WP_Query($args);
        $events = array();
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                
                $event_item = array(
                    'id' => $post_id,
                    'slug' => get_post_field('post_name', $post_id),
                    'title' => get_the_title(),
                    'excerpt' => get_the_excerpt(),
                    'date' => get_the_date('Y-m-d H:i:s'),
                    'image' => get_the_post_thumbnail_url($post_id, 'large'),
                    'link' => get_permalink($post_id),
                    'event_date' => get_post_meta($post_id, 'event_date', true),
                    'event_time' => get_post_meta($post_id, 'event_time', true),
                    'event_location' => get_post_meta($post_id, 'event_location', true),
                );
                
                $events[] = $event_item;
            }
            wp_reset_postdata();
        }
        
        return rest_ensure_response($events);
    }
    
    /**
     * Получение отдельного мероприятия с навигацией
     */
    public function get_single_event($request) {
        $identifier = $request->get_param('id');
        
        // Поиск по ID или slug
        $post = get_post_by_slug_or_id($identifier, 'events');
        
        if (!$post || $post->post_status !== 'publish') {
            return new WP_Error('event_not_found', 'Мероприятие не найдено', array('status' => 404));
        }
        
        // Получение галереи изображений
        $gallery = $this->get_events_gallery($post->ID);
        
        // Получение предыдущего и следующего мероприятия
        $navigation = $this->get_events_navigation($post->ID);
        
        $event_data = array(
            'id' => $post->ID,
            'slug' => $post->post_name,
            'title' => $post->post_title,
            'date' => get_the_date('Y-m-d H:i:s', $post->ID),
            'content' => apply_filters('the_content', $post->post_content),
            'main_image' => get_the_post_thumbnail_url($post->ID, 'large'),
            'gallery' => $gallery,
            'event_date' => get_post_meta($post->ID, 'event_date', true),
            'event_time' => get_post_meta($post->ID, 'event_time', true),
            'event_location' => get_post_meta($post->ID, 'event_location', true),
            'previous' => $navigation['previous'],
            'next' => $navigation['next'],
        );
        
        return rest_ensure_response($event_data);
    }
    
    /**
     * Получение галереи изображений мероприятия
     */
    private function get_events_gallery($post_id) {
        $gallery = array();
        
        $gallery_images = get_post_meta($post_id, 'events_gallery', true);
        
        if (!empty($gallery_images) && is_array($gallery_images)) {
            foreach ($gallery_images as $image_id) {
                $image_url = wp_get_attachment_image_url($image_id, 'large');
                if ($image_url) {
                    $gallery[] = $image_url;
                }
            }
        }
        
        return $gallery;
    }
    
    /**
     * Получение навигации между мероприятиями
     */
    private function get_events_navigation($current_id) {
        $navigation = array(
            'previous' => null,
            'next' => null,
        );
        
        // Предыдущее мероприятие (по дате мероприятия)
        $current_date = get_post_meta($current_id, 'event_date', true);
        
        $prev_args = array(
            'post_type' => 'events',
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => 'event_date',
                    'value' => $current_date,
                    'compare' => '<',
                    'type' => 'DATE'
                )
            ),
            'orderby' => 'meta_value',
            'meta_key' => 'event_date',
            'order' => 'DESC',
        );
        
        $prev_posts = get_posts($prev_args);
        if ($prev_posts) {
            $navigation['previous'] = array(
                'id' => $prev_posts[0]->ID,
                'slug' => $prev_posts[0]->post_name,
                'title' => $prev_posts[0]->post_title,
            );
        }
        
        // Следующее мероприятие (по дате мероприятия)
        $next_args = array(
            'post_type' => 'events',
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => 'event_date',
                    'value' => $current_date,
                    'compare' => '>',
                    'type' => 'DATE'
                )
            ),
            'orderby' => 'meta_value',
            'meta_key' => 'event_date',
            'order' => 'ASC',
        );
        
        $next_posts = get_posts($next_args);
        if ($next_posts) {
            $navigation['next'] = array(
                'id' => $next_posts[0]->ID,
                'slug' => $next_posts[0]->post_name,
                'title' => $next_posts[0]->post_title,
            );
        }
        
        return $navigation;
    }
    
    /**
     * Получение галереи изображений новости
     */
    private function get_news_gallery($post_id) {
        $gallery = array();
        
        // Получение изображений из галереи (используем ACF или мета-поля)
        // Временно используем встроенную галерею WordPress
        $gallery_images = get_post_meta($post_id, 'news_gallery', true);
        
        if (!empty($gallery_images) && is_array($gallery_images)) {
            foreach ($gallery_images as $image_id) {
                $image_url = wp_get_attachment_image_url($image_id, 'large');
                if ($image_url) {
                    $gallery[] = $image_url;
                }
            }
        }
        
        return $gallery;
    }
    
    /**
     * Получение навигации между новостями
     */
    private function get_news_navigation($current_id) {

    $navigation = array(
        'previous' => null,
        'next' => null,
    );


    $current_date = get_the_date('Y-m-d H:i:s', $current_id);


    // Более старая новость
    $previous_posts = get_posts(array(
        'post_type' => 'news',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'date_query' => array(
            array(
                'before' => $current_date,
                'inclusive' => false,
            )
        ),
        'orderby' => 'date',
        'order' => 'DESC'
    ));


    if (!empty($previous_posts)) {

        $navigation['previous'] = array(
            'id' => $previous_posts[0]->ID,
            'slug' => $previous_posts[0]->post_name,
            'title' => $previous_posts[0]->post_title,
        );

    }



    // Более новая новость
    $next_posts = get_posts(array(
        'post_type' => 'news',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'date_query' => array(
            array(
                'after' => $current_date,
                'inclusive' => false,
            )
        ),
        'orderby' => 'date',
        'order' => 'ASC'
    ));


    if (!empty($next_posts)) {

        $navigation['next'] = array(
            'id' => $next_posts[0]->ID,
            'slug' => $next_posts[0]->post_name,
            'title' => $next_posts[0]->post_title,
        );

    }


    return $navigation;
}
    
    /**
     * Загрузка текстового домена
     */
    public function load_textdomain() {
        load_plugin_textdomain('anastasis-cms', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
}

// Вспомогательная функция для поиска поста по ID или slug
if (!function_exists('get_post_by_slug_or_id')) {
    function get_post_by_slug_or_id($identifier, $post_type = 'post') {
        if (is_numeric($identifier)) {
            $post = get_post($identifier);
            // Проверяем, что пост правильного типа
            if ($post && $post->post_type === $post_type) {
                return $post;
            }
            return null;
        } else {
            $args = array(
                'name' => $identifier,
                'post_type' => $post_type,
                'post_status' => 'publish',
                'numberposts' => 1,
            );
            $posts = get_posts($args);
            return $posts ? $posts[0] : null;
        }
    }
}

// Инициализация плагина
function anastasis_cms_init() {
    return Anastasis_CMS::get_instance();
}
add_action('plugins_loaded', 'anastasis_cms_init');

// Подключение файла мета-полей
require_once plugin_dir_path(__FILE__) . 'anastasis-meta-fields.php';