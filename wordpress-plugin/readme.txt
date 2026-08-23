=== Anastasis CMS ===
Contributors: anastasis-team
Tags: cms, news, custom post type, rest api
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

CMS система для управления новостями и контентом сайта Анастасис.

== Description ==

Этот плагин создаёт Custom Post Type "Новости" с REST API для интеграции с frontend сайта.

== Features ==

* Custom Post Type "Новости" с русскими названиями в админке
* Поля новости: заголовок, главное изображение, краткое описание, полный текст, галерея изображений
* REST API endpoint для получения последних 3 новостей
* REST API endpoint для получения отдельной новости с навигацией
* Полная поддержка русского языка в административной панели

== Installation ==

1. Загрузите папку плагина в `/wp-content/plugins/`
2. Активируйте плагин через меню "Плагины" в WordPress
3. Используйте REST API endpoints для интеграции с frontend

== REST API Endpoints ==

**Получение последних 3 новостей:**
`GET /wp-json/anastasis/v1/news`

Возвращает массив новостей с полями:
- id: ID новости
- slug: slug новости
- title: заголовок
- excerpt: краткое описание
- date: дата публикации
- image: URL главного изображения
- link: URL новости

**Получение отдельной новости:**
`GET /wp-json/anastasis/v1/news/{id или slug}`

Возвращает объект новости с полями:
- id: ID новости
- slug: slug новости
- title: заголовок
- date: дата публикации
- content: полный текст новости
- main_image: URL главного изображения
- gallery: массив URL изображений галереи
- previous: объект предыдущей новости (id, slug, title)
- next: объект следующей новости (id, slug, title)

== Changelog ==

= 1.0.0 =
* Первая версия плагина
* Создан Custom Post Type "Новости"
* Добавлен REST API для новостей
* Добавлена галерея изображений