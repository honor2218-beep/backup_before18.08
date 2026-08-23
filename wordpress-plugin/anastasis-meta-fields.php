<?php
/**
 * Мета-поля для Custom Post Type "Новости"
 */

// Защита от прямого доступа
if (!defined('ABSPATH')) {
    exit;
}

class Anastasis_News_Meta_Fields {
    
    public function __construct() {
        // Добавление мета-полей для новостей
        add_action('add_meta_boxes', array($this, 'add_news_meta_boxes'));
        
        // Сохранение мета-полей для новостей
        add_action('save_post_news', array($this, 'save_news_meta_fields'));
        
        // Добавление мета-полей для мероприятий
        add_action('add_meta_boxes', array($this, 'add_events_meta_boxes'));
        
        // Сохранение мета-полей для мероприятий
        add_action('save_post_events', array($this, 'save_events_meta_fields'));
    }
    
    /**
     * Добавление мета-боксов для новостей
     */
public function add_news_meta_boxes() {

    add_meta_box(
        'news_gallery_meta_box',
        'Галерея изображений',
        array($this, 'render_news_gallery_meta_box'),
        'news',
        'normal',
        'high'
    );


    add_meta_box(
        'news_video_meta_box',
        'Видео YouTube',
        array($this, 'render_news_video_meta_box'),
        'news',
        'normal',
        'high'
    );

}
    /**
     * Добавление мета-боксов для мероприятий
     */
    public function add_events_meta_boxes() {
        add_meta_box(
            'events_details_meta_box',
            'Детали мероприятия',
            array($this, 'render_events_details_meta_box'),
            'events',
            'normal',
            'high'
        );
        
        add_meta_box(
            'events_gallery_meta_box',
            'Галерея изображений',
            array($this, 'render_events_gallery_meta_box'),
            'events',
            'normal',
            'high'
        );
    }
    
    /**
     * Рендер мета-бокса галереи
     */
    public function render_news_gallery_meta_box($post) {
        wp_nonce_field('news_gallery_meta_box', 'news_gallery_meta_box_nonce');
        
        $gallery_images = get_post_meta($post->ID, 'news_gallery', true);
        
        echo '<div class="news-gallery-container">';
        echo '<p class="description">Выберите изображения для галереи новости:</p>';
        echo '<input type="hidden" id="news_gallery_ids" name="news_gallery_ids" value="' . esc_attr($gallery_images) . '" />';
        echo '<button type="button" class="button" id="upload_gallery_button">Загрузить изображения</button>';
        echo '<div id="gallery_preview" class="gallery-preview" style="margin-top: 15px; display: flex; flex-wrap: wrap; gap: 10px;">';
        
        if (!empty($gallery_images)) {
            $image_ids = explode(',', $gallery_images);
            foreach ($image_ids as $image_id) {
                $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                if ($image_url) {
                    echo '<div class="gallery-item" style="position: relative; width: 100px;">';
                    echo '<img src="' . esc_url($image_url) . '" style="width: 100%; height: auto; border-radius: 4px;" />';
                    echo '<button type="button" class="remove-image button" data-id="' . esc_attr($image_id) . '" style="position: absolute; top: -5px; right: -5px; padding: 2px 6px; font-size: 12px;">×</button>';
                    echo '</div>';
                }
            }
        }
        
        echo '</div>';
        echo '</div>';
        
        // Подключение JavaScript для загрузки изображений
        echo '<script>
        jQuery(document).ready(function($) {
            var mediaUploader;
            
            $("#upload_gallery_button").on("click", function(e) {
                e.preventDefault();
                
                if (mediaUploader) {
                    mediaUploader.open();
                    return;
                }
                
                mediaUploader = wp.media.frames.file_frame = wp.media({
                    title: "Выберите изображения для галереи",
                    button: {
                        text: "Добавить изображения"
                    },
                    multiple: true
                });
                
                mediaUploader.on("select", function() {
                    var attachment_ids = [];
                    var current_ids = $("#news_gallery_ids").val();
                    
                    if (current_ids) {
                        attachment_ids = current_ids.split(",");
                    }
                    
                    var attachments = mediaUploader.state().get("selection").toJSON();
                    
                    attachments.forEach(function(attachment) {
                        if (!attachment_ids.includes(attachment.id.toString())) {
                            attachment_ids.push(attachment.id);
                            
                            $("#gallery_preview").append(
                                \'<div class="gallery-item" style="position: relative; width: 100px;">\' +
                                \'<img src="\' + attachment.sizes.thumbnail.url + \'" style="width: 100%; height: auto; border-radius: 4px;" />\' +
                                \'<button type="button" class="remove-image button" data-id="\' + attachment.id + \'" style="position: absolute; top: -5px; right: -5px; padding: 2px 6px; font-size: 12px;">×</button>\' +
                                \'</div>\'
                            );
                        }
                    });
                    
                    $("#news_gallery_ids").val(attachment_ids.join(","));
                    
                    $(".remove-image").on("click", function() {
                        var idToRemove = $(this).data("id");
                        $(this).parent().remove();
                        
                        var currentIds = $("#news_gallery_ids").val().split(",");
                        var newIds = currentIds.filter(function(id) {
                            return id !== idToRemove.toString();
                        });
                        
                        $("#news_gallery_ids").val(newIds.join(","));
                    });
                });
                
                mediaUploader.open();
            });
            
            $(".remove-image").on("click", function() {
                var idToRemove = $(this).data("id");
                $(this).parent().remove();
                
                var currentIds = $("#news_gallery_ids").val().split(",");
                var newIds = currentIds.filter(function(id) {
                    return id !== idToRemove.toString();
                });
                
                $("#news_gallery_ids").val(newIds.join(","));
            });
        });
        </script>';
    }
    
/**
 * Рендер мета-бокса видео YouTube
 */
public function render_news_video_meta_box($post) {

    wp_nonce_field('news_video_meta_box', 'news_video_meta_box_nonce');

    $video_url = get_post_meta($post->ID, 'news_video', true);

    echo '<div class="news-video-container">';

    echo '<p class="description">Вставьте ссылку на видео YouTube:</p>';

    echo '<input type="url" 
        id="news_video_url" 
        name="news_video_url" 
        value="' . esc_attr($video_url) . '" 
        class="widefat" 
        placeholder="https://www.youtube.com/watch?v=..." />';

    echo '</div>';
}
    /**
     * Сохранение мета-полей новостей
     */
    public function save_news_meta_fields($post_id) {
        // Проверка nonce


if (isset($_POST['news_video_meta_box_nonce'])) {
    if (!wp_verify_nonce($_POST['news_video_meta_box_nonce'], 'news_video_meta_box')) {
        return;
    }
}
        
        // Проверка автосохранения
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Проверка прав
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
      // Сохранение галереи
if (isset($_POST['news_gallery_ids'])) {
    $gallery_ids = sanitize_text_field($_POST['news_gallery_ids']);
    update_post_meta($post_id, 'news_gallery', $gallery_ids);
}

// Сохранение видео YouTube
if (isset($_POST['news_video_url'])) {
    $video_url = esc_url_raw($_POST['news_video_url']);
    update_post_meta($post_id, 'news_video', $video_url);
}

}
 /**
     * Рендер мета-бокса деталей мероприятия
     */
    public function render_events_details_meta_box($post) {
        wp_nonce_field('events_details_meta_box', 'events_details_meta_box_nonce');
        
        $event_date = get_post_meta($post->ID, 'event_date', true);
        $event_time = get_post_meta($post->ID, 'event_time', true);
        $event_location = get_post_meta($post->ID, 'event_location', true);
        
        echo '<div class="events-details-container">';
        echo '<div class="events-field">';
        echo '<label for="event_date">Дата мероприятия:</label>';
        echo '<input type="date" id="event_date" name="event_date" value="' . esc_attr($event_date) . '" class="regular-text" />';
        echo '</div>';
        
        echo '<div class="events-field">';
        echo '<label for="event_time">Время мероприятия:</label>';
        echo '<input type="time" id="event_time" name="event_time" value="' . esc_attr($event_time) . '" class="regular-text" />';
        echo '</div>';
        
        echo '<div class="events-field">';
        echo '<label for="event_location">Место проведения:</label>';
        echo '<input type="text" id="event_location" name="event_location" value="' . esc_attr($event_location) . '" class="regular-text" placeholder="Адрес или название места" />';
        echo '</div>';
        echo '</div>';
    }
    
    /**
     * Рендер мета-бокса галереи мероприятий
     */
    public function render_events_gallery_meta_box($post) {
        wp_nonce_field('events_gallery_meta_box', 'events_gallery_meta_box_nonce');
        
        $gallery_images = get_post_meta($post->ID, 'events_gallery', true);
        
        echo '<div class="events-gallery-container">';
        echo '<p class="description">Выберите изображения для галереи мероприятия:</p>';
        echo '<input type="hidden" id="events_gallery_ids" name="events_gallery_ids" value="' . esc_attr($gallery_images) . '" />';
        echo '<button type="button" class="button" id="upload_events_gallery_button">Загрузить изображения</button>';
        echo '<div id="events_gallery_preview" class="gallery-preview" style="margin-top: 15px; display: flex; flex-wrap: wrap; gap: 10px;">';
        
        if (!empty($gallery_images)) {
            $image_ids = explode(',', $gallery_images);
            foreach ($image_ids as $image_id) {
                $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                if ($image_url) {
                    echo '<div class="gallery-item" style="position: relative; width: 100px;">';
                    echo '<img src="' . esc_url($image_url) . '" style="width: 100%; height: auto; border-radius: 4px;" />';
                    echo '<button type="button" class="remove-events-image button" data-id="' . esc_attr($image_id) . '" style="position: absolute; top: -5px; right: -5px; padding: 2px 6px; font-size: 12px;">×</button>';
                    echo '</div>';
                }
            }
        }
        
        echo '</div>';
        echo '</div>';
        
        // Подключение JavaScript для загрузки изображений мероприятий
        echo '<script>
        jQuery(document).ready(function($) {
            var eventsMediaUploader;
            
            $("#upload_events_gallery_button").on("click", function(e) {
                e.preventDefault();
                
                if (eventsMediaUploader) {
                    eventsMediaUploader.open();
                    return;
                }
                
                eventsMediaUploader = wp.media.frames.file_frame = wp.media({
                    title: "Выберите изображения для галереи мероприятия",
                    button: {
                        text: "Добавить изображения"
                    },
                    multiple: true
                });
                
                eventsMediaUploader.on("select", function() {
                    var attachment_ids = [];
                    var current_ids = $("#events_gallery_ids").val();
                    
                    if (current_ids) {
                        attachment_ids = current_ids.split(",");
                    }
                    
                    var attachments = eventsMediaUploader.state().get("selection").toJSON();
                    
                    attachments.forEach(function(attachment) {
                        if (!attachment_ids.includes(attachment.id.toString())) {
                            attachment_ids.push(attachment.id);
                            
                            $("#events_gallery_preview").append(
                                \'<div class="gallery-item" style="position: relative; width: 100px;">\' +
                                \'<img src="\' + attachment.sizes.thumbnail.url + \'" style="width: 100%; height: auto; border-radius: 4px;" />\' +
                                \'<button type="button" class="remove-events-image button" data-id="\' + attachment.id + \'" style="position: absolute; top: -5px; right: -5px; padding: 2px 6px; font-size: 12px;">×</button>\' +
                                \'</div>\'
                            );
                        }
                    });
                    
                    $("#events_gallery_ids").val(attachment_ids.join(","));
                    
                    $(".remove-events-image").on("click", function() {
                        var idToRemove = $(this).data("id");
                        $(this).parent().remove();
                        
                        var currentIds = $("#events_gallery_ids").val().split(",");
                        var newIds = currentIds.filter(function(id) {
                            return id !== idToRemove.toString();
                        });
                        
                        $("#events_gallery_ids").val(newIds.join(","));
                    });
                });
                
                eventsMediaUploader.open();
            });
            
            $(".remove-events-image").on("click", function() {
                var idToRemove = $(this).data("id");
                $(this).parent().remove();
                
                var currentIds = $("#events_gallery_ids").val().split(",");
                var newIds = currentIds.filter(function(id) {
                    return id !== idToRemove.toString();
                });
                
                $("#events_gallery_ids").val(newIds.join(","));
            });
        });
        </script>';
    }
    
    /**
     * Сохранение мета-полей мероприятий
     */
    public function save_events_meta_fields($post_id) {
        // Проверка nonce
        if (!isset($_POST['events_details_meta_box_nonce']) || !wp_verify_nonce($_POST['events_details_meta_box_nonce'], 'events_details_meta_box')) {
            return;
        }
        
        // Проверка автосохранения
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Проверка прав
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Сохранение даты мероприятия
        if (isset($_POST['event_date'])) {
            $event_date = sanitize_text_field($_POST['event_date']);
            update_post_meta($post_id, 'event_date', $event_date);
        }
        
        // Сохранение времени мероприятия
        if (isset($_POST['event_time'])) {
            $event_time = sanitize_text_field($_POST['event_time']);
            update_post_meta($post_id, 'event_time', $event_time);
        }
        
        // Сохранение места проведения
        if (isset($_POST['event_location'])) {
            $event_location = sanitize_text_field($_POST['event_location']);
            update_post_meta($post_id, 'event_location', $event_location);
        }
        
        // Сохранение галереи мероприятий
        if (isset($_POST['events_gallery_ids'])) {
            $gallery_ids = sanitize_text_field($_POST['events_gallery_ids']);
            update_post_meta($post_id, 'events_gallery', $gallery_ids);
        }
    }
}

// Инициализация мета-полей
function anastasis_news_meta_fields_init() {
    new Anastasis_News_Meta_Fields();
}
add_action('init', 'anastasis_news_meta_fields_init');