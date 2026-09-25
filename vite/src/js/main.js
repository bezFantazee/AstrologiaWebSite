import '../style/main.css';
import heroPhoto from '../assets/hero_photo.JPG';
import heroImage from '../assets/hero_image.jpg';

import { calculatePurpose } from './core/api/purposeApi';
import {renderPurpose} from './ui';
 

document.addEventListener("DOMContentLoaded", () => {
    //устанавливаем фото на блок для hero
    document.querySelector('.hero-block-photo').style.background = 
    `url(${heroPhoto}) center/cover no-repeat`;

    const svgImg = document.getElementById("svg-hero-img");
    if (svgImg) {
        svgImg.setAttribute('href', heroImage);
        console.log("SVG href updated!");
    } else {
        console.error("Element #svg-hero-img not found!");
    }


    //hamburger menu animation
    const hamburgerMenu = document.querySelector('#ham');
    const navItems = document.querySelectorAll('.nav-link');

    function navAnimation(val1, val2) {
        navItems.forEach((nav, i) => {
            nav.classList.replace(
                `slide-${val1}-${i + 1}`,
                `slide-${val2}-${i + 1}`
            );
        });
    }

    function toggleNav() {
        hamburgerMenu.classList.toggle("active");
        
        if(hamburgerMenu.classList.contains("active")) {
            navAnimation("out", "in");
        } else {
            navAnimation("in", "out");
        }
    }

    hamburgerMenu.addEventListener("click", toggleNav);
    navItems.forEach((nav) => {
        nav.addEventListener("click", toggleNav);
    })
    //ripple для кнопок
    const buttons = document.querySelectorAll(".button");
    buttons.forEach(btn => {
        btn.onclick = function (e) {
            console.log("add ripple");
            let ripple = document.createElement("span");
            ripple.classList.add("ripple");
            this.appendChild(ripple);

            const rect = this.getBoundingClientRect();

            let x = e.clientX - rect.left;
            let y = e.clientY - rect.top;

            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;

            setTimeout(() => {
                ripple.remove();
            }, 300);
        }
    });

    //появление элементов при скроле
    const options = {
        root: null,
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');

                observer.unobserve(entry.target);
            }
        });
    }, options);

    const elements = document.querySelectorAll('.hidden');
    console.log("Найдено элементов:", elements.length);

    elements.forEach(el => observer.observe(el));

    //получение данных из php
    const form = document.getElementById('purposeForm');
    if(form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('ajax', '1');

            try {
                const data = await calculatePurpose(formData);
                const container = document.getElementById('purpose-result');
                const moon = document.getElementById('card-moon');
                const authBtn = document.getElementById('auth-button');

                let isPurposeOpen = false;

                if (data.success) {
                    const html = renderPurpose(data.data);
                    
                    container.innerHTML = html;
                    container.classList.remove('active');
                    container.style.maxHeight = "0px";

                    isPurposeOpen = true;
                    moon.classList.remove('is-collapsed');

                    requestAnimationFrame(() => {
                        const fullHeight = container.scrollHeight;
                        requestAnimationFrame(() => {
                            authBtn.classList.add('active');
                            container.classList.add('active');
                            moon.classList.add('active')
                            
                            container.style.maxHeight = fullHeight + 'px';
                            moon.classList.add('is-open');
                        });
                    });
                } else {
                    showAlert(data.error, "Ошибка");                
                }

                moon.addEventListener('click', ()=> {
                    if(!container.innerHTML.trim()) return;

                    if(isPurposeOpen) {
                        container.style.maxHeight = '0px';
                        container.classList.remove('active');
                        moon.classList.add('is-collapsed');
                        moon.classList.remove('is-open');
                        isPurposeOpen = false;
                    } else {
                        container.classList.add('active');
                        container.style.maxHeight =container.scrollHeight + 'px';
                        moon.classList.remove('is-collapsed');
                        moon.classList.add('is-open');
                        isPurposeOpen = true;
                    }
                })
            } catch (err) {
                showAlert("Ошибка соединения с сервером", "Ошибка");
            }
        });
    }

    //custom alert
    function showAlert(message, title = "Результат") {
        const modal = document.getElementById('custom-alert');
        const titleEl = document.getElementById('alert-title');
        const textEl = document.getElementById('alert-text');

        if(modal && titleEl && textEl) {
            titleEl.innerText = title; // Заголовок обычно оставляют текстом
            textEl.innerHTML = message; // Теперь здесь будет работать HTML
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }


    function closeAlert() {
        const modal = document.getElementById('custom-alert');
        modal.classList.remove('active');

        document.body.style.overflow = '';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('custom-alert');
        if(event.target === modal) {
            closeAlert();
        }
    }

    const closePurposeBtn = document.getElementById('closeBtn');
    if(closePurposeBtn) {
        closePurposeBtn.addEventListener('click', () => {
            closeAlert();
        });
    }

    //сохраняем флаги что переход внутри сайта
    document.querySelectorAll('a[href*="page="]').forEach(link => {
        link.addEventListener('click', () => {
            sessionStorage.setItem('scrollY', window.scrollY);
            sessionStorage.setItem('internal-nav', '1');
        });
    });

    // появление меню профиля
    const profileIcon = document.getElementById('profile-icon');
    const profileModal = document.getElementById('profile-modal');
    const profileCloseBtn = document.getElementById('profile-close-btn');

    if (profileIcon && profileModal && profileCloseBtn) {

        profileIcon.addEventListener('click', (event) => {
            event.stopPropagation();
            profileModal.classList.toggle('active');
        });

        profileCloseBtn.addEventListener('click', (event) => {
            event.stopPropagation();
            profileModal.classList.toggle('active');
        });

        document.addEventListener('click', (event) => {
            const isClickInsideModal =
                profileModal.contains(event.target);

            const isClickOnIcon =
                profileIcon.contains(event.target);

            if (!isClickInsideModal && !isClickOnIcon) {
                profileModal.classList.remove('active');
            }
        });
    }
});

//закрепление поля навинации
window.addEventListener('scroll', function() {
    const nav = this.document.querySelector('.hero-nav');
    const scrollPosition = this.window.scrollY;
    const triggerPoint = 794;

    if(scrollPosition > triggerPoint) {
        nav.style.position = 'fixed';
        nav.style.top = '10px';
        nav.style.zIndex = '1000';
        nav.style.width = 'clamp(314px, calc(117.143px + 50.476vw), 844px)';
        nav.style.opacity = '0.95';
    } else {
        nav.style.position = 'static';
        nav.style.opacity = '1'
    }
});

//скролл к началу контента
window.addEventListener('load', () => {
    if (sessionStorage.getItem('internal-nav')) {
        const scrollY = sessionStorage.getItem('scrollY');

        if (scrollY !== null) {
            window.scrollTo({
                top: parseInt(scrollY),
                behavior: 'auto'
            });
        }

        sessionStorage.removeItem('internal-nav');
        sessionStorage.removeItem('scrollY');
    }
});