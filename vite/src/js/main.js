import '../style/main.css';

import heroPhoto from '../assets/hero_photo.JPG';
import heroImage from '../assets/hero_image.jpg';

import { initPurposeForm } from './features/purpose/birthDataForm';
import { initPurposeController } from './features/purpose/purposeController.js';


document.addEventListener('DOMContentLoaded', () => {

    //Hero
    const heroBlockPhoto =
        document.querySelector('.hero-block-photo');

    if (heroBlockPhoto) {
        heroBlockPhoto.style.background =
            `url(${heroPhoto}) center/cover no-repeat`;
    }

    const svgImg =
        document.getElementById('svg-hero-img');

    if (svgImg) {
        svgImg.setAttribute('href', heroImage);
        console.log('SVG href updated!');
    }


    //hamburger menu

    const hamburgerMenu =
        document.querySelector('#ham');

    const navItems =
        document.querySelectorAll('.nav-link');

    if (hamburgerMenu) {

        function navAnimation(val1, val2) {
            navItems.forEach((nav, i) => {
                nav.classList.replace(
                    `slide-${val1}-${i + 1}`,
                    `slide-${val2}-${i + 1}`
                );
            });
        }

        function toggleNav() {
            hamburgerMenu.classList.toggle('active');

            if (hamburgerMenu.classList.contains('active')) {
                navAnimation('out', 'in');
            } else {
                navAnimation('in', 'out');
            }
        }

        hamburgerMenu.addEventListener(
            'click',
            toggleNav
        );

        navItems.forEach((nav) => {
            nav.addEventListener(
                'click',
                toggleNav
            );
        });
    }


    //ripple effect

    const buttons =
        document.querySelectorAll('.button');

    buttons.forEach((button) => {

        button.addEventListener('click', (event) => {

            const ripple =
                document.createElement('span');

            ripple.classList.add('ripple');

            button.appendChild(ripple);

            const rect =
                button.getBoundingClientRect();

            const x =
                event.clientX - rect.left;

            const y =
                event.clientY - rect.top;

            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;

            setTimeout(() => {
                ripple.remove();
            }, 300);
        });
    });


    //animation on scroll

    const observerOptions = {
        root: null,
        threshold: 0.1
    };

    const observer =
        new IntersectionObserver(
            (entries, observer) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            'visible'
                        );

                        observer.unobserve(
                            entry.target
                        );
                    }
                });
            },
            observerOptions
        );

    const hiddenElements =
        document.querySelectorAll('.hidden');

    console.log(
        'Найдено элементов:',
        hiddenElements.length
    );

    hiddenElements.forEach((element) => {
        observer.observe(element);
    });


    // purpose

    initPurposeForm();

    initPurposeController();


    //internal navigation

    document
        .querySelectorAll('a[href*="page="]')
        .forEach((link) => {

            link.addEventListener('click', () => {

                sessionStorage.setItem(
                    'scrollY',
                    window.scrollY
                );

                sessionStorage.setItem(
                    'internal-nav',
                    '1'
                );
            });
        });


    //profile menu

    const profileIcon =
        document.getElementById('profile-icon');

    const profileModal =
        document.getElementById('profile-modal');

    const profileCloseBtn =
        document.getElementById(
            'profile-close-btn'
        );

    if (
        profileIcon &&
        profileModal &&
        profileCloseBtn
    ) {

        profileIcon.addEventListener(
            'click',
            (event) => {

                event.stopPropagation();

                profileModal.classList.toggle(
                    'active'
                );
            }
        );

        profileCloseBtn.addEventListener(
            'click',
            (event) => {

                event.stopPropagation();

                profileModal.classList.toggle(
                    'active'
                );
            }
        );

        document.addEventListener(
            'click',
            (event) => {

                const isClickInsideModal =
                    profileModal.contains(
                        event.target
                    );

                const isClickOnIcon =
                    profileIcon.contains(
                        event.target
                    );

                if (
                    !isClickInsideModal &&
                    !isClickOnIcon
                ) {
                    profileModal.classList.remove(
                        'active'
                    );
                }
            }
        );
    }
});


//fixed navigation

window.addEventListener('scroll', () => {

    const nav =
        document.querySelector('.hero-nav');

    if (!nav) {
        return;
    }

    const scrollPosition =
        window.scrollY;

    const triggerPoint = 794;

    if (scrollPosition > triggerPoint) {

        nav.style.position = 'fixed';
        nav.style.top = '10px';
        nav.style.zIndex = '1000';
        nav.style.width =
            'clamp(314px, calc(117.143px + 50.476vw), 844px)';
        nav.style.opacity = '0.95';

    } else {

        nav.style.position = 'static';
        nav.style.opacity = '1';
    }
});


//restore scroll position

window.addEventListener('load', () => {

    const isInternalNavigation =
        sessionStorage.getItem('internal-nav');

    if (!isInternalNavigation) {
        return;
    }

    const scrollY =
        sessionStorage.getItem('scrollY');

    if (scrollY !== null) {

        window.scrollTo({
            top: parseInt(scrollY, 10),
            behavior: 'auto'
        });
    }

    sessionStorage.removeItem('internal-nav');
    sessionStorage.removeItem('scrollY');
});
