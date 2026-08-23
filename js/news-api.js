/* =========================================================
   NEWS API CONFIGURATION AND FUNCTIONALITY
   ========================================================= */

// API Configuration
const NEWS_API_CONFIG = {
    baseUrl: 'http://anastasis-test.local', // Заменить на реальный URL WordPress
    endpoint: '/wp-json/anastasis/v1/news',
    timeout: 10000 // 10 seconds
};

// News API Class
class NewsAPI {
    constructor(config) {
        this.config = config;
    }

    /**
     * Fetch latest news for news.html
     * @returns {Promise<Array>} Array of news objects
     */
    async fetchLatestNews() {
        try {
            const url = `${this.config.baseUrl}${this.config.endpoint}`;
            const response = await this.fetchWithTimeout(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching latest news:', error);
            throw error;
        }
    }

    /**
     * Fetch single news by ID or slug for news-single.html
     * @param {string|number} identifier - News ID or slug
     * @returns {Promise<Object>} Single news object
     */
    async fetchSingleNews(identifier) {
        try {
            const url = `${this.config.baseUrl}${this.config.endpoint}/${identifier}`;
            const response = await this.fetchWithTimeout(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching single news:', error);
            throw error;
        }
    }

    /**
     * Fetch with timeout
     * @param {string} url 
     * @param {object} options 
     * @returns {Promise<Response>}
     */
    async fetchWithTimeout(url, options = {}) {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), this.config.timeout);

        try {
            const response = await fetch(url, {
                ...options,
                signal: controller.signal
            });
            clearTimeout(timeoutId);
            return response;
        } catch (error) {
            clearTimeout(timeoutId);
            if (error.name === 'AbortError') {
                throw new Error('Request timeout');
            }
            throw error;
        }
    }

    /**
     * Format date from WordPress format to Russian format
     * @param {string} dateString - ISO date string
     * @returns {string} Formatted date in Russian
     */
    static formatDate(dateString) {
        const date = new Date(dateString);
        const options = { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        return date.toLocaleDateString('ru-RU', options);
    }

    /**
     * Truncate text to specified length
     * @param {string} text - Text to truncate
     * @param {number} maxLength - Maximum length
     * @returns {string} Truncated text
     */
    static truncateText(text, maxLength = 150) {
        if (text.length <= maxLength) return text;
        return text.substr(0, maxLength).trim() + '...';
    }
}

// News Renderer Class
class NewsRenderer {
    constructor(api) {
        this.api = api;
    }

    /**
     * Render news cards for news.html
     * @param {Array} news - Array of news objects
     * @param {HTMLElement} container - Container element
     */
    renderNewsCards(news, container) {
    if (!news || news.length === 0) {
        this.renderError(container, 'Нет доступных новостей');
        return;
    }

    const grid = document.createElement('div');
    grid.className = 'news-api-grid';

    news.forEach(item => {
        const card = this.createNewsCard(item);
        grid.appendChild(card);
    });

    container.innerHTML = '';
    container.appendChild(grid);


    // NEWS SLIDER BUTTONS

    const next = document.querySelector('.news-arrow-next');
    const prev = document.querySelector('.news-arrow-prev');


    if (next && prev) {

        next.onclick = () => {

            grid.scrollBy({
                left: 340,
                behavior: 'smooth'
            });

        };


        prev.onclick = () => {

            grid.scrollBy({
                left: -340,
                behavior: 'smooth'
            });

        };

    }

}

    /**
     * Create single news card element
     * @param {Object} item - News object
     * @returns {HTMLElement} News card element
     */
    createNewsCard(item) {
        const card = document.createElement('article');
        card.className = 'news-api-card';

        const image = document.createElement('img');
        image.className = 'news-api-card-image';
        image.src = item.image || 'images/news-placeholder.jpg';
        image.alt = item.title || 'Новость';
        image.loading = 'lazy';

        const content = document.createElement('div');
        content.className = 'news-api-card-content';

        const date = document.createElement('span');
        date.className = 'news-api-card-date';
        date.textContent = NewsAPI.formatDate(item.date);

        const title = document.createElement('h3');
        title.className = 'news-api-card-title';
        title.textContent = item.title;

        const excerpt = document.createElement('p');
        excerpt.className = 'news-api-card-excerpt';
        excerpt.textContent = NewsAPI.truncateText(item.excerpt, 120);

        const link = document.createElement('a');
        link.className = 'news-api-card-link';
        link.href = `news-single.html?id=${item.id || item.slug}`;
        link.textContent = 'Подробнее';

        content.appendChild(date);
        content.appendChild(title);
        content.appendChild(excerpt);
        content.appendChild(link);

        card.appendChild(image);
        card.appendChild(content);

        return card;
    }

    /**
     * Render single news page for news-single.html
     * @param {Object} news - News object
     * @param {HTMLElement} container - Container element
     */
    renderSingleNews(news, container) {
        if (!news) {
            this.renderError(container, 'Новость не найдена');
            return;
        }

        const article = document.createElement('article');
        article.className = 'news-api-single';

        // Header
        const header = document.createElement('div');
        header.className = 'news-api-single-header';

        const date = document.createElement('span');
        date.className = 'news-api-single-date';
        date.textContent = NewsAPI.formatDate(news.date);

        const title = document.createElement('h1');
        title.className = 'news-api-single-title';
        title.textContent = news.title;

        header.appendChild(date);
        header.appendChild(title);

        // Main image
        const mainImage = document.createElement('img');
        mainImage.className = 'news-api-single-main-image';
        mainImage.src = news.main_image || news.image || 'images/news-placeholder.jpg';
        mainImage.alt = news.title;

        // Content
        const content = document.createElement('div');
        content.className = 'news-api-single-content';
        content.innerHTML = news.content;

        // Gallery
        let gallery = null;
        if (news.gallery && news.gallery.length > 0) {
            gallery = this.createGallery(news.gallery);
        }

        // Navigation
        const navigation = this.createNavigation(news.previous, news.next);

        article.appendChild(header);
        article.appendChild(mainImage);
        article.appendChild(content);
// Video YouTube
if (news.video) {
    const video = document.createElement('div');
    video.className = 'news-api-video';

    const videoId = new URL(news.video).searchParams.get('v');

    if (videoId) {
        const iframe = document.createElement('iframe');

        iframe.src = `https://www.youtube.com/embed/${videoId}`;
        iframe.width = '100%';
        iframe.height = '500';
        iframe.frameBorder = '0';
        iframe.allow =
            'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
        iframe.allowFullscreen = true;

        video.appendChild(iframe);
        article.appendChild(video);
    }
}
        if (gallery) article.appendChild(gallery);
        article.appendChild(navigation);

        container.innerHTML = '';
        container.appendChild(article);
    }

    /**
     * Create gallery element
     * @param {Array} images - Array of image URLs
     * @returns {HTMLElement} Gallery element
     */
    createGallery(images) {
        const gallery = document.createElement('div');
        gallery.className = 'news-api-gallery';

        const title = document.createElement('h2');
        title.className = 'news-api-gallery-title';
        title.textContent = 'Галерея';

        const grid = document.createElement('div');
        grid.className = 'news-api-gallery-grid';

        images.forEach(imageUrl => {
            const item = document.createElement('div');
            item.className = 'news-api-gallery-item';

            const img = document.createElement('img');
            img.src = imageUrl;
            img.alt = 'Фото из галереи';
            img.loading = 'lazy';

            item.appendChild(img);
            grid.appendChild(item);
        });

        gallery.appendChild(title);
        gallery.appendChild(grid);

        return gallery;
    }

    /**
     * Create navigation between news
     * @param {Object} previous - Previous news object
     * @param {Object} next - Next news object
     * @returns {HTMLElement} Navigation element
     */
createNavigation(previous, next) {

    const navigation = document.createElement('nav');
    navigation.className = 'news-api-navigation';


    // Previous
    if (previous) {

        const prevLink = document.createElement('a');
        prevLink.className = 'news-api-nav-link news-api-nav-prev';
        prevLink.href = `news-single.html?id=${previous.id || previous.slug}`;
        prevLink.innerHTML = '← Назад';

        navigation.appendChild(prevLink);

    } else {

        const prevLink = document.createElement('span');
        prevLink.className = 'news-api-nav-link news-api-nav-prev disabled';
        prevLink.textContent = '← Назад';

        navigation.appendChild(prevLink);
    }



    // All news
    const allNewsLink = document.createElement('a');

    allNewsLink.className = 'news-api-nav-link news-api-nav-all';

    allNewsLink.href = 'news.html';

    allNewsLink.textContent = 'Все новости';

    navigation.appendChild(allNewsLink);




    // Next
    if (next) {

        const nextLink = document.createElement('a');

        nextLink.className = 'news-api-nav-link news-api-nav-next';

        nextLink.href = `news-single.html?id=${next.id || next.slug}`;

        nextLink.innerHTML = 'Вперёд →';

        navigation.appendChild(nextLink);

    } else {

        const nextLink = document.createElement('span');

        nextLink.className = 'news-api-nav-link news-api-nav-next disabled';

        nextLink.textContent = 'Вперёд →';

        navigation.appendChild(nextLink);
    }


    return navigation;
}

    /**
     * Render loading state
     * @param {HTMLElement} container - Container element
     */
    renderLoading(container) {
        container.innerHTML = '<div class="news-api-loading">Загрузка новостей</div>';
    }

    /**
     * Render error state
     * @param {HTMLElement} container - Container element
     * @param {string} message - Error message
     */
    renderError(container, message) {
        container.innerHTML = `<div class="news-api-error">${message}</div>`;
    }
}

// Initialize News API
const newsAPI = new NewsAPI(NEWS_API_CONFIG);
const newsRenderer = new NewsRenderer(newsAPI);

// Export for use in HTML files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { newsAPI, newsRenderer, NEWS_API_CONFIG };
}