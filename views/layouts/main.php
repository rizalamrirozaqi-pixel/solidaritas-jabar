<?php
/** @var yii\web\View $this */
/** @var string $content */
use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;
AppAsset::register($this);
$route = Yii::$app->controller->route;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="scroll-smooth">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit-no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap" rel="stylesheet">
    <?php $this->head() ?>
</head>
<body class="bg-white font-roboto">
<?php $this->beginBody() ?>

<header class="bg-white/90 backdrop-blur shadow-md sticky top-0 z-50 hidden md:block">
    <nav class="container-sm mx-auto px-6 py-3 flex justify-between items-center">
        <div class="flex items-center">
            <a href="<?= Yii::$app->homeUrl ?>">
                <?= Html::img('@web/assets/img/logo-navbar.png', [
                    'alt' => 'Solidaritas Logo',
                    'class' => 'h-10'
                ]) ?>
            </a>
        </div>
        <nav id="navbar" class="flex items-center space-x-8 text-lg font-light">
            <a href="<?= Yii::$app->homeUrl ?>"
               class="nav-link <?= $route === 'site/index' ? 'text-green-600' : 'text-gray-500' ?> hover:text-green-600 transition duration-300">
                <i class="fa-solid fa-house mr-1"></i>
                <span>Beranda</span>
            </a>
            <span class="text-gray-200">|</span>
            <a href="<?= Url::to(['/site/index', '#' => 'kontak']) ?>"
               class="nav-link text-gray-500 hover:text-green-600 transition duration-300">
                <i class="fa-solid fa-bullhorn mr-1"></i>
                <span>Pengaduan</span>
            </a>
            <span class="text-gray-200">|</span>
            <a href="<?= Url::to(['site/search']) ?>"
               class="nav-link <?= $route === 'site/search' ? 'text-green-600' : 'text-gray-500' ?> hover:text-green-600 transition duration-300">
                <i class="fa-solid fa-magnifying-glass mr-1"></i>
                <span>Pencarian</span>
            </a>
        </nav>
    </nav>
</header>

<main role="main" class="pb-24 md:pb-0">
    <div class=" mx-auto flex flex-col">
        <?= $content ?>
    </div>
</main>

<footer class="bg-white mt-12 border-t-2 border-gray-200 hidden md:block">
    <div class="container-sm mx-auto px-6 py-4 flex justify-between items-center">
        <p class="text-sm text-gray-500">Copyright © 2018 - 2020</p>
        <div class="flex items-center justify-center gap-2 ">
             <svg width="33" height="30" viewBox="0 0 33 30" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.8598 0L18.0388 0.0409183C18.1913 0.0129306 18.3485 0.0207754 18.4972 0.0637844C18.6099 0.0637844 18.7213 0.0890575 18.834 0.0950749C20.5546 0.375486 22.046 1.11563 23.3421 2.21561C24.1593 2.90947 24.8426 3.73651 25.3607 4.65867C26.5451 6.74355 26.8224 9.19433 26.132 11.4752C25.7752 12.6877 25.1527 13.8128 24.3063 14.7751C24.2374 14.8545 24.1811 14.952 24.0558 14.9496C23.6239 14.5277 23.1638 14.1333 22.6784 13.769C21.0739 12.6199 19.1282 11.9956 17.1272 11.9879C16.61 11.9879 16.0941 11.9879 15.5769 11.9879C15.3673 11.9934 15.1624 11.9274 14.9985 11.8017C14.8346 11.6759 14.7223 11.4984 14.6816 11.3007C14.6425 11.1189 14.665 10.9299 14.7459 10.7614C14.8269 10.5929 14.9619 10.4537 15.1311 10.3644C15.2768 10.2901 15.4397 10.2528 15.6045 10.2561C15.9726 10.2561 16.3396 10.2561 16.7077 10.2561C17.2537 10.2561 17.6644 9.88538 17.6607 9.40519C17.6569 8.925 17.2574 8.56276 16.7002 8.56276C16.143 8.56276 15.5732 8.56276 15.0109 8.56276C11.0038 8.56276 6.99661 8.56276 2.98945 8.56276C2.56369 8.56276 2.6263 8.50619 2.6238 8.9238C2.6238 9.50267 2.6238 10.0815 2.6238 10.6604C2.6238 10.7206 2.6238 10.7808 2.6238 10.8409C2.62819 10.9057 2.60802 10.9698 2.56705 11.0213C2.52607 11.0729 2.46704 11.1084 2.4009 11.1214C2.33564 11.1368 2.2668 11.1294 2.20668 11.1005C2.14657 11.0716 2.09912 11.0231 2.07282 10.9637C1.40036 9.85168 0.727913 8.74207 0.0704883 7.62404C0.0244434 7.54464 0.000186096 7.45528 1.06652e-06 7.36438C-0.000183963 7.27348 0.0237093 7.18403 0.0694307 7.10445C0.115152 7.02487 0.181197 6.95779 0.261344 6.90952C0.341492 6.86125 0.433105 6.83339 0.527555 6.82854C0.59768 6.82253 0.667805 6.82854 0.739183 6.82854H13.4845C13.954 6.82854 14.2721 6.642 14.4186 6.28457C14.4663 6.16674 14.4858 6.0401 14.4756 5.91405C14.4654 5.788 14.4258 5.66577 14.3598 5.55642C14.2938 5.44707 14.203 5.35341 14.0941 5.28237C13.9853 5.21134 13.8612 5.16476 13.7311 5.14608C13.6301 5.13544 13.5284 5.13142 13.4268 5.13404H5.42255C4.85904 5.13404 4.45958 4.81753 4.42076 4.34937C4.37944 3.81262 4.78391 3.40224 5.3662 3.40103C6.94652 3.40103 8.52684 3.40103 10.1084 3.40103C10.3409 3.4221 10.5726 3.35355 10.7525 3.21045C10.9323 3.06736 11.0457 2.86145 11.0676 2.63803C11.0896 2.4146 11.0182 2.19195 10.8693 2.01907C10.7204 1.84619 10.5062 1.73723 10.2737 1.71616C10.0959 1.6957 9.91432 1.70894 9.73525 1.70052C9.50579 1.69726 9.2861 1.61071 9.12026 1.45826C8.95443 1.3058 8.85472 1.09871 8.84116 0.87854C8.82924 0.669984 8.89837 0.464611 9.03512 0.302274C9.17187 0.139936 9.3665 0.0322099 9.58123 0L17.5279 0H17.8598Z" fill="#00B7F0"></path> <path d="M17.9469 29.9666L17.754 29.9763C17.6961 29.9988 17.6328 30.0055 17.5712 29.9955H7.63468C7.6034 29.9973 7.57204 29.9973 7.54076 29.9955C6.18478 29.9733 4.87503 29.5182 3.81786 28.7018C2.48799 27.6788 1.67654 26.3502 1.49621 24.7207C1.12931 21.3955 3.2819 18.9825 5.92788 18.2219C6.49707 18.0606 7.0876 17.9795 7.68101 17.9812C10.7941 17.9812 13.9071 17.9884 17.0202 17.9812C19.7964 17.974 22.1243 16.9727 24.0152 15.023C24.027 15.0133 24.0395 15.0044 24.0528 14.9966C24.178 14.9869 24.2318 15.076 24.2944 15.1494C25.4731 16.4816 26.2189 18.1169 26.4395 19.8526C26.676 21.5321 26.4006 23.2415 25.6469 24.7736C24.3846 27.319 22.3422 28.9858 19.5109 29.7524C19.2768 29.8089 19.0398 29.8539 18.8009 29.8872C18.717 29.8872 18.6356 29.9354 18.5504 29.8956C18.4252 29.9305 18.3138 29.9979 18.1748 29.9715C18.1011 29.9472 18.0215 29.9455 17.9469 29.9666Z" fill="#FECB29"></path> <path d="M24.0539 14.9532C24.7695 14.2171 25.3375 13.3603 25.7294 12.4259C26.2759 11.1828 26.5159 9.8351 26.4306 8.4881C26.326 6.5205 25.5407 4.64283 24.1992 3.15308C22.7766 1.55245 20.9772 0.568005 18.8396 0.144381C18.8396 0.0661545 18.8784 0.0757823 18.9272 0.107073C19.4372 0.138755 19.9431 0.214887 20.4387 0.33453C21.6911 0.591907 22.9037 1.0037 24.0464 1.55967C27.288 3.12906 29.8705 5.72065 31.362 8.9009C31.9197 10.073 32.3029 11.3147 32.5002 12.5896C32.5503 12.9133 32.6017 13.2358 32.6518 13.5523C32.6868 13.6402 32.633 13.7389 32.6868 13.8243L32.6981 14.1396C32.7181 14.7101 32.7206 15.2805 32.6981 15.851L32.6868 16.1627C32.6355 16.2493 32.6868 16.3492 32.6518 16.4371C32.4397 18.4121 31.828 20.3283 30.851 22.0778C29.2132 24.9889 26.6301 27.3057 23.4954 28.6753C22.159 29.2627 20.738 29.653 19.2804 29.833L18.8872 29.8799C18.8371 29.9064 18.7958 29.9136 18.787 29.8426C20.8896 29.4754 22.796 28.422 24.1841 26.8604C25.3295 25.614 26.0758 24.0761 26.333 22.4316C26.7475 19.796 26.0976 17.4155 24.3695 15.3178C24.2836 15.1926 24.1784 15.0806 24.0577 14.9857C24.054 14.9752 24.0527 14.9642 24.0539 14.9532Z" fill="#009C57"></path></svg>
            <span class="text-base text-gray-500 font-semibold">Jabar Digital Service</span>
        </div>
    </div>
</footer>

<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white shadow-[0_-2px_10px_rgba(0,0,0,0.05)] z-50 border-t border-gray-100">
    <div class="flex justify-around">
        <a href="<?= Yii::$app->homeUrl ?>" class="flex-1 flex flex-col items-center justify-center text-center p-3 <?= $route === 'site/index' ? 'text-green-600' : 'text-gray-500' ?> hover:bg-green-50 transition">
            <i class="fa-solid fa-house fa-lg"></i>
            <span class="text-xs mt-1 font-medium">Beranda</span>
        </a>
        <a href="<?= Url::to(['/site/index', '#' => 'kontak']) ?>" class="flex-1 flex flex-col items-center justify-center text-center p-3 text-gray-500 hover:bg-green-50 transition">
            <i class="fa-solid fa-bullhorn fa-lg"></i>
            <span class="text-xs mt-1 font-medium">Pengaduan</span>
        </a>
        <a href="<?= Url::to(['site/search']) ?>" class="flex-1 flex flex-col items-center justify-center text-center p-3 <?= $route === 'site/search' ? 'text-green-600' : 'text-gray-500' ?> hover:bg-green-50 transition">
            <i class="fa-solid fa-magnifying-glass fa-lg"></i>
            <span class="text-xs mt-1 font-medium">Pencarian</span>
        </a>
    </div>
</nav>

<a href="#" id="scrollToTopBtn" class="fixed bottom-24 md:bottom-8 right-8 bg-green-500 hover:bg-green-600 text-white h-12 w-12 flex items-center justify-center rounded-full shadow-lg transition-opacity duration-300 z-40 opacity-0 pointer-events-none">
    <i class="fa-solid fa-caret-up text-2xl"></i>
</a>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const desktopNavLinks = document.querySelectorAll('#navbar .nav-link');
    const route = '<?= Yii::$app->controller->route ?>';
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');

    // --- 1. Fungsi untuk tombol Scroll to Top ---
    if (scrollToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
            } else {
                scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
            }
        });
        scrollToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // --- 2. Logika Navigasi Desktop ---
    if (desktopNavLinks.length > 0) {
        const clearDesktopActiveStates = () => {
            desktopNavLinks.forEach(link => {
                link.classList.remove('text-green-600');
                link.classList.add('text-gray-500');
            });
        };

        desktopNavLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (route === 'site/index' && href.startsWith('#')) {
                    e.preventDefault();
                    const targetElement = document.querySelector(href);
                    if (targetElement) {
                        targetElement.scrollIntoView({ behavior: 'smooth' });
                        history.pushState(null, '', href);
                    }
                }
            });
        });

        // --- 3. Intersection Observer untuk menandai link aktif saat scroll (HANYA di Halaman Beranda) ---
        if (route === 'site/index') {
            const anchorLinks = Array.from(desktopNavLinks).filter(link => link.getAttribute('href').includes('#'));
            const sections = anchorLinks.map(link => document.querySelector(link.hash)).filter(Boolean);

            if (sections.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const activeId = `#${entry.target.id}`;
                            clearDesktopActiveStates();
                            const activeLink = document.querySelector(`#navbar .nav-link[href*="${activeId}"]`);
                            const homeLink = Array.from(desktopNavLinks).find(l => l.getAttribute('href').includes('site/index') && !l.hash);
                            
                            if (homeLink) homeLink.classList.remove('text-green-600');
                            if (activeLink) activeLink.classList.add('text-green-600');
                        }
                    });
                }, { threshold: 0.5 });
                sections.forEach(section => observer.observe(section));
            }
            if (window.location.hash) {
                const targetElement = document.querySelector(window.location.hash);
                if (targetElement) {
                   setTimeout(() => targetElement.scrollIntoView({ behavior: 'smooth' }), 100);
                }
            }
        }
    }
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>