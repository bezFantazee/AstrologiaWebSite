<?php
$is_logged_in = isset($_SESSION['user_id']);

$page = $_GET['page'] ?? 'main';

$menus = [
    'main' => [
        ['#about', 'О предназначении'],
        ['#calculator', 'Рассчитать'],
        ['#contacts', 'Контакты'],
    ],
    'profile' => [
        ['#profile-info', 'Профиль'],
        ['#purpose', 'Ваше предназначение'],
        ['#contacts', 'Контакты'],
    ],
    'services' => [
        ['#services', 'Услуги'],
        ['#contacts', 'Контакты'],
    ]
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="http://localhost:5173/style/main.css">

    <title>Расчет северного и южного узла</title>
</head>

<body>

<header>
    <div class="container hero">
        <div class="hero-blocks">
            <div class="hero-block hero-block-photo hidden"></div>
            <div class="hero-block hero-block-image-big hidden"></div>
            <svg class="hero-block-image-small hidden" viewBox="0 0 307 244" 
                fill="none" 
                xmlns="http://w3.org"
                style="overflow: visible"
                preserveAspectRatio="xMidYMid meet">
                <defs>
                    <filter id="shadow" x="-50%" y="-50%" width="200%" height="200%" filterUnits="userSpaceOnUse">
                        <feDropShadow dx="0" dy="0" stdDeviation="25" flood-color="white"/>
                    </filter>

                    <pattern id="image-bg" patternUnits="userSpaceOnUse" x="0" y="0" width="307" height="244">
                        <image id="svg-hero-img" 
                            href="" 
                            x="0" 
                            y="0" 
                            width="307" 
                            height="244" 
                            preserveAspectRatio="xMidYMid slice"/>
                    </pattern>
                </defs>
                <path d="M307 243.5H118.5C53.0543 243.5 0 190.446 0 125V0C0 0 36.2425 67.923 104.5 67.923C198.5 67.923 307 67.923 307 67.923V243.5Z" 
                    fill="url(#image-bg)"
                    stroke="#CE968E" 
                    stroke-width="3" 
                    filter="url(#shadow)"/>
            </svg>

            <svg class="hero-block-color hidden" width="523" height="416" viewBox="0 0 523 416" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <g filter="url(#filter0_d_6_8)">
                <path d="M25 25H297.917C408.374 25 497.917 114.543 497.917 225V390.878C497.917 390.878 459.146 296.054 337.721 296.054C190.734 296.054 25 296.054 25 296.054V25Z" fill="#BFC9B3" />
                <path d="M297.917 26.5C407.545 26.5001 496.417 115.372 496.417 225V384.304C495.145 381.874 493.433 378.801 491.235 375.27C485.651 366.295 476.932 354.337 464.388 342.38C439.278 318.446 398.871 294.554 337.722 294.554H26.5V26.5H297.917Z" stroke="#CF968E" stroke-opacity="0.8" stroke-width="3" />
            </g>
            <defs>
                <filter id="filter0_d_6_8" x="0" y="0" width="522.917" height="415.878" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                <feOffset />
                <feGaussianBlur stdDeviation="12.5" />
                <feComposite in2="hardAlpha" operator="out" />
                <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 1 0" />
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_6_8" />
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_6_8" result="shape" />
                </filter>
            </defs>
            </svg>
            <div class="hero-title-container hidden">
                <h1 class="hero-title">Предназначение, профессия и деньги по твоей натальной карте</h1>
            </div>
            </div>
            <div class="hero-nav hidden">
                <div class="hero-nav-icons-container">

                    <div class="humburger-menu-container">
                        <svg id="ham" class="ham hamRotate ham1" viewBox="0 0 100 100" width="60">
                            <path
                                    class="line top"
                                    d="m 30,33 h 40 c 0,0 9.044436,-0.654587 9.044436,-8.508902 0,-7.854315 -8.024349,-11.958003 -14.89975,-10.85914 -6.875401,1.098863 -13.637059,4.171617 -13.637059,16.368042 v 40" />
                            <path
                                    class="line middle"
                                    d="m 30,50 h 40" />
                            <path
                                    class="line bottom"
                                    d="m 30,67 h 40 c 12.796276,0 15.357889,-11.717785 15.357889,-26.851538 0,-15.133752 -4.786586,-27.274118 -16.667516,-27.274118 -11.88093,0 -18.499247,6.994427 -18.435284,17.125656 l 0.252538,40" />
                        </svg>

                        <nav>
                            <ul class="nav">
                                <?php foreach ($menus[$page] ?? [] as $index => $item): ?>
                                    <li>
                                        <a
                                            href="<?= $item[0] ?>"
                                            class="nav-link slide-out-<?= $index + 1 ?>"
                                        >
                                            <?= $item[1] ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </nav>
                    </div>
                    
                    <a href="index.php?page=main"><svg class="hero-nav-home-icon" width="557" height="612" viewBox="0 0 557 612" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M330.284 70.8838C301.264 43.0385 255.447 43.0385 226.427 70.8838L72.2129 218.862C68.4346 222.486 65.8929 227.209 64.9483 232.359C46.4773 333.089 45.1139 436.209 60.9153 537.393L64.6659 561.409H163.881V354.366C163.881 340.556 175.074 329.366 188.881 329.366H367.83C381.637 329.366 392.83 340.556 392.83 354.366V561.409H492.044L495.794 537.393C511.597 436.209 510.234 333.089 491.76 232.359C490.817 227.209 488.277 222.486 484.497 218.862L330.284 70.8838ZM191.809 34.8065C240.174 -11.6022 316.537 -11.6022 364.9 34.8065L519.114 182.784C530.467 193.677 538.104 207.867 540.94 223.343C560.427 329.596 561.864 438.376 545.197 545.106L539.17 583.689C536.677 599.646 522.937 611.409 506.787 611.409H367.83C354.02 611.409 342.83 600.216 342.83 586.409V379.366H213.88V586.409C213.88 600.216 202.688 611.409 188.881 611.409H49.9236C33.7743 611.409 20.0313 599.646 17.5396 583.689L11.5143 545.106C-5.15407 438.376 -3.71607 329.596 15.7683 223.343C18.6063 207.867 26.2423 193.677 37.5946 182.784L191.809 34.8065Z" fill="#CF968E" />
                    </svg></a>
                    
                    <?php if (!$is_logged_in): ?>
                        <svg id="profile-icon" class="hero-nav-profile-icon hero-nav-icon-no-login" width="800" height="800" viewBox="0 0 800 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M401.5 767.5C607.606 767.5 774.688 602.965 774.688 400C774.688 197.035 607.606 32.5 401.5 32.5C195.394 32.5 28.3125 197.035 28.3125 400C28.3125 602.965 195.394 767.5 401.5 767.5Z" stroke="#CF968E" stroke-width="50" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M134.938 137.5L668.062 662.5" stroke="#CF968E" stroke-width="50" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg class="hero-nav-profile-icon" width="50" height="50" viewBox="0 0 800 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M400 775C607.107 775 775 607.107 775 400C775 192.893 607.107 25 400 25C192.893 25 25 192.893 25 400C25 607.107 192.893 775 400 775Z" stroke="#CF968E" stroke-width="50" stroke-miterlimit="10" stroke-linejoin="round" />
                            <path d="M650 675C650 536.925 538.075 425 400 425C261.925 425 150 536.925 150 675" stroke="#CF968E" stroke-width="50" stroke-miterlimit="10" stroke-linejoin="round" />
                            <path d="M400 425C482.843 425 550 357.843 550 275C550 192.157 482.843 125 400 125C317.157 125 250 192.157 250 275C250 357.843 317.157 425 400 425Z" stroke="#CF968E" stroke-width="50" stroke-miterlimit="10" stroke-linejoin="round" />
                        </svg>
                    <?php else: ?>
                        <a href="index.php?page=profile"><svg class="hero-nav-profile-icon" width="50" height="50" viewBox="0 0 800 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M400 775C607.107 775 775 607.107 775 400C775 192.893 607.107 25 400 25C192.893 25 25 192.893 25 400C25 607.107 192.893 775 400 775Z" stroke="#CF968E" stroke-width="50" stroke-miterlimit="10" stroke-linejoin="round" />
                            <path d="M650 675C650 536.925 538.075 425 400 425C261.925 425 150 536.925 150 675" stroke="#CF968E" stroke-width="50" stroke-miterlimit="10" stroke-linejoin="round" />
                            <path d="M400 425C482.843 425 550 357.843 550 275C550 192.157 482.843 125 400 125C317.157 125 250 192.157 250 275C250 357.843 317.157 425 400 425Z" stroke="#CF968E" stroke-width="50" stroke-miterlimit="10" stroke-linejoin="round" />
                        </svg></a>
                    <?php endif; ?>
                </div>
                
                <div id="profile-modal" class="profile-modal base-text">
                    <svg id = "profile-close-btn" class="auth-modal-close-button" width="14" height="14" viewBox="0 0 548 548" fill="#CE968E" xmlns="http://www.w3.org/2000/svg">
                        <path d="M523 25L25 523M25 25L185.071 185.071M274 274L523 523" stroke="#CE968E" stroke-width="50" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <?php if (!$is_logged_in): ?>
                        <?php include __DIR__ . '/auth-modal.php';?>
                    <?php else: ?>
                        <?php include __DIR__ . '/go-profile-modal.php';?>
                    <?php endif; ?>
                </div>

                <a href="index.php?page=services" class="nav-accent-link">перейти к услугам</a>
            </div>
    </div>
</header>