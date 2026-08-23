const heroSlides = document.querySelectorAll('.hero-bg');

let currentSlide = 0;


function changeSlide() {

    heroSlides[currentSlide].classList.remove('active');


    currentSlide++;


    if(currentSlide >= heroSlides.length){

        currentSlide = 0;

    }


    heroSlides[currentSlide].classList.add('active');

}


if(heroSlides.length > 0){

    setInterval(changeSlide,10000);

}


// =========================
// BURGER MENU
// =========================

const burger = document.querySelector('.burger');
const nav = document.querySelector('.header-right nav');


if(burger){

    burger.addEventListener('click', () => {

        nav.classList.toggle('active');
        burger.classList.toggle('active');

    });

}


// =========================
// CLOSE MOBILE MENU AFTER LINK CLICK
// =========================

const navLinks = document.querySelectorAll('.header-right nav a');


navLinks.forEach(link => {

    link.addEventListener('click', function(){

        if(window.innerWidth <= 1100){

            const parent = this.closest('.menu-item');

            // если есть подменю — оставляем меню открытым
            if(parent && parent.querySelector('.submenu')){
                return;
            }

            nav.classList.remove('active');
            burger.classList.remove('active');

            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });

        }

    });

});

// =========================
// CLOSE MENU OUTSIDE CLICK
// =========================

document.addEventListener('click', (e) => {

    if(
        burger &&
        !burger.contains(e.target) &&
        !nav.contains(e.target)
    ){

        nav.classList.remove('active');

        burger.classList.remove('active');


        document.querySelectorAll('.menu-item').forEach(item => {

            item.classList.remove('active');

        });

    }

});


// =========================
// BURGER SUBMENU
// =========================

const menuToggles = document.querySelectorAll('.menu-toggle');

menuToggles.forEach(toggle => {

    toggle.addEventListener('click', function(e){

        // Для обычного desktop ничего не меняем
        if(window.innerWidth > 1100){
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        const parent = this.closest('.menu-item');

        if(!parent){
            return;
        }

        // закрываем все остальные
        document.querySelectorAll('.menu-item').forEach(item => {

            if(item !== parent){
                item.classList.remove('active');
            }

        });

        // открываем / закрываем текущий
        parent.classList.toggle('active');

    });

});
// =========================
// TOUCH DEVICE SUBMENU
// =========================

menuToggles.forEach(toggle => {

    toggle.addEventListener('pointerdown', function(e){

        // Работаем ТОЛЬКО с настоящим touch
        if(e.pointerType !== 'touch'){
            return;
        }

        // На мобильном/планшете уже работает основной burger-код
        if(window.innerWidth <= 1100){
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        const parent = this.closest('.menu-item');

        if(!parent){
            return;
        }

        // Закрываем остальные
        document.querySelectorAll('.menu-item').forEach(item => {

            if(item !== parent){
                item.classList.remove('active');
            }

        });

        // Открываем текущее
        parent.classList.add('active');

    });

});
// =========================
// SPECIALISTS
// =========================

document.querySelectorAll(".specialist-more").forEach(button => {

    button.addEventListener("click", () => {

        const currentCard = button.closest(".specialist-card");


        document.querySelectorAll(".specialist-card").forEach(card => {

            if (card !== currentCard) {

                card.classList.remove("active");

                const otherButton = card.querySelector(".specialist-more");

                if (otherButton) {

                    otherButton.textContent = "Подробнее";

                }

            }

        });


        currentCard.classList.toggle("active");


        if (currentCard.classList.contains("active")) {

            button.textContent = "Скрыть";

        } else {

            button.textContent = "Подробнее";

        }

    });

});
// =========================
// PHONE LINKS
// =========================

(function () {

    const phoneRegex = /\+375(?:\s|\u00A0)*\(?\d{2}\)?(?:\s|\u00A0)*\d{3}(?:[-\s\u00A0]*)\d{2}(?:[-\s\u00A0]*)\d{2}/g;

    const walker = document.createTreeWalker(
        document.body,
        NodeFilter.SHOW_TEXT
    );

    const textNodes = [];

    while (walker.nextNode()) {

        const node = walker.currentNode;
        const parent = node.parentElement;

        if (!parent) continue;

        // Не трогаем текст внутри ссылок
        if (parent.closest('a')) continue;

        // Не трогаем скрипты и стили
        if (
            parent.closest('script, style')
        ) continue;

        phoneRegex.lastIndex = 0;

        if (phoneRegex.test(node.nodeValue)) {
            textNodes.push(node);
        }
    }

    textNodes.forEach(node => {

        const text = node.nodeValue;
        const fragment = document.createDocumentFragment();

        let lastIndex = 0;
        let match;

        phoneRegex.lastIndex = 0;

        while ((match = phoneRegex.exec(text)) !== null) {

            // Текст перед номером
            if (match.index > lastIndex) {
                fragment.appendChild(
                    document.createTextNode(
                        text.slice(lastIndex, match.index)
                    )
                );
            }

            const phoneText = match[0];

            const link = document.createElement('a');

            link.href = 'tel:+' + phoneText.replace(/\D/g, '');
            link.textContent = phoneText;
            link.className = 'phone-link';

            fragment.appendChild(link);

            lastIndex = match.index + phoneText.length;
        }

        // Текст после последнего номера
        if (lastIndex < text.length) {
            fragment.appendChild(
                document.createTextNode(
                    text.slice(lastIndex)
                )
            );
        }

        node.parentNode.replaceChild(fragment, node);
    });

})();

// =========================
// DONATION COPY REQUISITES
// =========================

document.addEventListener('DOMContentLoaded', () => {

    const copyButton = document.querySelector('.copy-requisites');

    if (!copyButton) {
        return;
    }


    copyButton.addEventListener('click', () => {

        const requisites = document.querySelector('.donation-requisites');


        if (!requisites) {

            alert('Блок реквизитов не найден');

            return;

        }


        const text = requisites.innerText;


        const textarea = document.createElement('textarea');

        textarea.value = text;

        textarea.style.position = 'fixed';

        textarea.style.opacity = '0';


        document.body.appendChild(textarea);


        textarea.select();


        try {

            document.execCommand('copy');


            copyButton.textContent = 'Скопировано ✓';


            setTimeout(() => {

                copyButton.textContent = 'Скопировать реквизиты';

            },2000);


        } catch(e) {

            alert('Ошибка копирования');

        }


        textarea.remove();


    });

});