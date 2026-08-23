/* =========================================================
   EVENTS API CONFIGURATION AND FUNCTIONALITY
   ========================================================= */

// API Configuration
const EVENTS_API_CONFIG = {
    baseUrl: 'https://your-wordpress-site.com', // Заменить на реальный URL WordPress
    endpoint: '/wp-json/anastasis/v1/events',
    timeout: 10000 // 10 seconds
};

// Events API Class
class EventsAPI {
    constructor(config) {
        this.config = config;
    }

    /**
     * Fetch latest events for events.html
     * @returns {Promise<Array>} Array of events objects
     */
    async fetchLatestEvents() {
        try {
            const url = `${this.config.baseUrl}${this.config.endpoint}`;
            const response = await this.fetchWithTimeout(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching latest events:', error);
            throw error;
        }
    }

    /**
     * Fetch single event by ID or slug for events-single.html
     * @param {string|number} identifier - Event ID or slug
     * @returns {Promise<Object>} Single event object
     */
    async fetchSingleEvent(identifier) {
        try {
            const url = `${this.config.baseUrl}${this.config.endpoint}/${identifier}`;
            const response = await this.fetchWithTimeout(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching single event:', error);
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
     * Format event date and time
     * @param {string} dateString - Event date
     * @param {string} timeString - Event time
     * @returns {string} Formatted date and time
     */
    static formatEventDateTime(dateString, timeString) {
        const date = new Date(dateString);
        const dateOptions = { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        const formattedDate = date.toLocaleDateString('ru-RU', dateOptions);
        
        if (timeString) {
            return `${formattedDate} в ${timeString}`;
        }
        
        return formattedDate;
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

// Events Renderer Class
class EventsRenderer {
    constructor(api) {
        this.api = api;
    }

    /**
     * Render events cards for events.html
     * @param {Array} events - Array of events objects
     * @param {HTMLElement} container - Container element
     */
    renderEventsCards(events, container) {
        if (!events || events.length === 0) {
            this.renderError(container, 'Нет доступных мероприятий');
            return;
        }

        const grid = document.createElement('div');
        grid.className = 'events-api-grid';

        events.forEach(item => {
            const card = this.createEventCard(item);
            grid.appendChild(card);
        });

        container.innerHTML = '';
        container.appendChild(grid);
    }

    /**
     * Create single event card element
     * @param {Object} item - Event object
     * @returns {HTMLElement} Event card element
     */
    createEventCard(item) {
        const card = document.createElement('article');
        card.className = 'events-api-card';

        const image = document.createElement('img');
        image.className = 'events-api-card-image';
        image.src = item.image || 'images/events-placeholder.jpg';
        image.alt = item.title || 'Мероприятие';
        image.loading = 'lazy';

        const content = document.createElement('div');
        content.className = 'events-api-card-content';

        const date = document.createElement('span');
        date.className = 'events-api-card-date';
        date.textContent = EventsAPI.formatEventDateTime(item.event_date, item.event_time);

        const title = document.createElement('h3');
        title.className = 'events-api-card-title';
        title.textContent = item.title;

        const excerpt = document.createElement('p');
        excerpt.className = 'events-api-card-excerpt';
        excerpt.textContent = EventsAPI.truncateText(item.excerpt, 120);

        const link = document.createElement('a');
        link.className = 'events-api-card-link';
        link.href = `events-single.html?id=${item.id || item.slug}`;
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
     * Render single event page for events-single.html
     * @param {Object} event - Event object
     * @param {HTMLElement} container - Container element
     */
    renderSingleEvent(event, container) {
        if (!event) {
            this.renderError(container, 'Мероприятие не найдено');
            return;
        }

        const article = document.createElement('article');
        article.className = 'events-api-single';

        // Header
        const header = document.createElement('div');
        header.className = 'events-api-single-header';

        const date = document.createElement('span');
        date.className = 'events-api-single-date';
        date.textContent = EventsAPI.formatEventDateTime(event.event_date, event.event_time);

        const title = document.createElement('h1');
        title.className = 'events-api-single-title';
        title.textContent = event.title;

        header.appendChild(date);
        header.appendChild(title);

        // Main image
        const mainImage = document.createElement('img');
        mainImage.className = 'events-api-single-main-image';
        mainImage.src = event.main_image || event.image || 'images/events-placeholder.jpg';
        mainImage.alt = event.title;

        // Event details
        const details = this.createEventDetails(event);

        // Content
        const content = document.createElement('div');
        content.className = 'events-api-single-content';
        content.innerHTML = event.content;

        // Gallery
        let gallery = null;
        if (event.gallery && event.gallery.length > 0) {
            gallery = this.createGallery(event.gallery);
        }

        // Navigation
        const navigation = this.createNavigation(event.previous, event.next);

        article.appendChild(header);
        article.appendChild(mainImage);
        article.appendChild(details);
        article.appendChild(content);
        if (gallery) article.appendChild(gallery);
        article.appendChild(navigation);

        container.innerHTML = '';
        container.appendChild(article);
    }

    /**
     * Create event details element
     * @param {Object} event - Event object
     * @returns {HTMLElement} Details element
     */
    createEventDetails(event) {
        const details = document.createElement('div');
        details.className = 'events-api-details';

        if (event.event_date || event.event_time) {
            const dateItem = document.createElement('div');
            dateItem.className = 'events-api-detail-item';
            
            const dateLabel = document.createElement('div');
            dateLabel.className = 'events-api-detail-label';
            dateLabel.textContent = 'Дата и время';
            
            const dateValue = document.createElement('div');
            dateValue.className = 'events-api-detail-value';
            dateValue.textContent = EventsAPI.formatEventDateTime(event.event_date, event.event_time);
            
            dateItem.appendChild(dateLabel);
            dateItem.appendChild(dateValue);
            details.appendChild(dateItem);
        }

        if (event.event_location) {
            const locationItem = document.createElement('div');
            locationItem.className = 'events-api-detail-item';
            
            const locationLabel = document.createElement('div');
            locationLabel.className = 'events-api-detail-label';
            locationLabel.textContent = 'Место проведения';
            
            const locationValue = document.createElement('div');
            locationValue.className = 'events-api-detail-value';
            locationValue.textContent = event.event_location;
            
            locationItem.appendChild(locationLabel);
            locationItem.appendChild(locationValue);
            details.appendChild(locationItem);
        }

        return details;
    }

    /**
     * Create gallery element
     * @param {Array} images - Array of image URLs
     * @returns {HTMLElement} Gallery element
     */
    createGallery(images) {
        const gallery = document.createElement('div');
        gallery.className = 'events-api-gallery';

        const title = document.createElement('h2');
        title.className = 'events-api-gallery-title';
        title.textContent = 'Галерея';

        const grid = document.createElement('div');
        grid.className = 'events-api-gallery-grid';

        images.forEach(imageUrl => {
            const item = document.createElement('div');
            item.className = 'events-api-gallery-item';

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
     * Create navigation between events
     * @param {Object} previous - Previous event object
     * @param {Object} next - Next event object
     * @returns {HTMLElement} Navigation element
     */
    createNavigation(previous, next) {
        const navigation = document.createElement('nav');
        navigation.className = 'events-api-navigation';

        // Previous link
        if (previous) {
            const prevLink = document.createElement('a');
            prevLink.className = 'events-api-nav-link events-api-nav-prev';
            prevLink.href = `events-single.html?id=${previous.id || previous.slug}`;
            prevLink.innerHTML = '← Назад';
            navigation.appendChild(prevLink);
        } else {
            const prevLink = document.createElement('span');
            prevLink.className = 'events-api-nav-link events-api-nav-prev disabled';
            prevLink.textContent = '← Назад';
            navigation.appendChild(prevLink);
        }

        // Next link
        if (next) {
            const nextLink = document.createElement('a');
            nextLink.className = 'events-api-nav-link events-api-nav-next';
            nextLink.href = `events-single.html?id=${next.id || next.slug}`;
            nextLink.innerHTML = 'Вперёд →';
            navigation.appendChild(nextLink);
        } else {
            const nextLink = document.createElement('span');
            nextLink.className = 'events-api-nav-link events-api-nav-next disabled';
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
        container.innerHTML = '<div class="events-api-loading">Загрузка мероприятий</div>';
    }

    /**
     * Render error state
     * @param {HTMLElement} container - Container element
     * @param {string} message - Error message
     */
    renderError(container, message) {
        container.innerHTML = `<div class="events-api-error">${message}</div>`;
    }
}

// Initialize Events API
const eventsAPI = new EventsAPI(EVENTS_API_CONFIG);
const eventsRenderer = new EventsRenderer(eventsAPI);

// Export for use in HTML files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { eventsAPI, eventsRenderer, EVENTS_API_CONFIG };
}