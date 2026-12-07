<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

$pageTitle       = $pageTitle ?? '';
$pageDescription = $pageDescription ?? SITE_DESCRIPTION;
$activePage      = $activePage ?? '';
$bodyClass       = $bodyClass ?? '';
$canonicalPath   = $canonicalPath ?? '';
?>
<!DOCTYPE html>
<html lang="<?= e(SITE_LANGUAGE); ?>" dir="<?= e(SITE_DIRECTION); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e(page_title($pageTitle)); ?></title>

    <meta name="description" content="<?= e($pageDescription); ?>">
    <meta name="theme-color" content="#0c332b">
    <meta name="robots" content="index, follow">
    <meta name="format-detection" content="telephone=no">

    <?php if ($canonicalPath !== ''): ?>
        <link rel="canonical" href="<?= e(site_url($canonicalPath)); ?>">
    <?php endif; ?>

    <meta property="og:locale" content="fa_IR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME); ?>">
    <meta property="og:title" content="<?= e(page_title($pageTitle)); ?>">
    <meta property="og:description" content="<?= e($pageDescription); ?>">

    <link rel="icon" type="image/png" href="<?= e(asset_url('img/logo-pvesal.png')); ?>">
    <link rel="apple-touch-icon" href="<?= e(asset_url('img/logo-pvesal.png')); ?>">

    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')); ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/pages.css')); ?>">

    <script>
        document.documentElement.classList.add('js');
    </script>
</head>

<body class="<?= e($bodyClass); ?>">
<a class="skip-link" href="#main-content">رفتن به محتوای اصلی</a>

<symbol id="i-message" viewBox="0 0 24 24">
    <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 21l2-5.2a8.4 8.4 0 1 1 16-4.3z"/>
</symbol>

<symbol id="i-link" viewBox="0 0 24 24">
    <path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1"/>
    <path d="M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.1-1.1"/>
</symbol>

<svg class="sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <symbol id="i-menu" viewBox="0 0 24 24">
        <path d="M3 6h18M3 12h18M3 18h18"/>
    </symbol>

    <symbol id="i-close" viewBox="0 0 24 24">
        <path d="M6 6l12 12M18 6 6 18"/>
    </symbol>

    <symbol id="i-arrow-left" viewBox="0 0 24 24">
        <path d="M19 12H5M11 18l-6-6 6-6"/>
    </symbol>

    <symbol id="i-arrow-up-left" viewBox="0 0 24 24">
        <path d="M17 17 7 7M7 7h10M7 7v10"/>
    </symbol>

    <symbol id="i-chevron-down" viewBox="0 0 24 24">
        <path d="m6 9 6 6 6-6"/>
    </symbol>

    <symbol id="i-user" viewBox="0 0 24 24">
        <circle cx="12" cy="8" r="4"/>
        <path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>
    </symbol>

    <symbol id="i-users" viewBox="0 0 24 24">
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
    </symbol>

    <symbol id="i-book" viewBox="0 0 24 24">
        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
    </symbol>

    <symbol id="i-cap" viewBox="0 0 24 24">
        <path d="M22 10 12 5 2 10l10 5 10-5z"/>
        <path d="M6 12v5c0 1.5 3 3 6 3s6-1.5 6-3v-5M22 10v6"/>
    </symbol>

    <symbol id="i-heart" viewBox="0 0 24 24">
        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
    </symbol>

    <symbol id="i-compass" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path d="m16.2 7.8-2.2 6.2-6.2 2.2 2.2-6.2 6.2-2.2z"/>
    </symbol>

    <symbol id="i-flask" viewBox="0 0 24 24">
        <path d="M9 3h6M10 3v6L5.5 18a2 2 0 0 0 1.8 3h9.4a2 2 0 0 0 1.8-3L14 9V3"/>
        <path d="M7.5 15h9"/>
    </symbol>

    <symbol id="i-trophy" viewBox="0 0 24 24">
        <path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4z"/>
        <path d="M7 6H4a3 3 0 0 0 3 3M17 6h3a3 3 0 0 1-3 3"/>
    </symbol>

    <symbol id="i-settings" viewBox="0 0 24 24">
        <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3"/>
        <path d="M1 14h6M9 8h6M17 16h6"/>
    </symbol>

    <symbol id="i-video" viewBox="0 0 24 24">
        <rect x="2" y="6" width="13" height="12" rx="2"/>
        <path d="m15 10 6-3.5v11L15 14"/>
    </symbol>

    <symbol id="i-phone" viewBox="0 0 24 24">
        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>
    </symbol>

    <symbol id="i-location" viewBox="0 0 24 24">
        <path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/>
        <circle cx="12" cy="10" r="2.5"/>
    </symbol>

    <symbol id="i-clock" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path d="M12 7v5l3 2"/>
    </symbol>

    <symbol id="i-calendar" viewBox="0 0 24 24">
        <rect x="3" y="4" width="18" height="18" rx="2"/>
        <path d="M16 2v4M8 2v4M3 10h18"/>
    </symbol>

    <symbol id="i-check-circle" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path d="m8.5 12 2.5 2.5 4.5-5"/>
    </symbol>

    <symbol id="i-shield" viewBox="0 0 24 24">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
    </symbol>

    <symbol id="i-instagram" viewBox="0 0 24 24">
        <rect x="2.5" y="2.5" width="19" height="19" rx="5"/>
        <circle cx="12" cy="12" r="4"/>
        <path d="M17.5 6.5h.01"/>
    </symbol>
</svg>

<div class="announce">
    <div class="container announce__inner">
        <span class="announce__dot" aria-hidden="true"></span>

        <span>
            <strong>پیش‌ثبت‌نام سال تحصیلی ۱۴۰۵–۱۴۰۶ آغاز شد</strong>
            <span class="announce__separator">—</span>
            ظرفیت پذیرش شعب محدود است.
        </span>

        <a href="<?= e(site_url('register.php')); ?>">
            ثبت درخواست
            <svg class="ic" aria-hidden="true">
                <use href="#i-arrow-left"></use>
            </svg>
        </a>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container header__inner">
        <a
            class="brand"
            href="<?= e(site_url('index.php')); ?>"
            aria-label="<?= e(SITE_NAME); ?>، صفحه اصلی"
        >
            <img
                class="brand__mark"
                src="<?= e(asset_url('img/logo-pvesal.png')); ?>"
                alt=""
                width="46"
                height="46"
            >

            <span class="brand__text">
                <small>مجتمع آموزشی</small>
                <strong>شهدای رهپویان وصال</strong>
            </span>
        </a>

        <nav class="nav" aria-label="منوی اصلی">
            <ul class="nav__list">
                <?php foreach ($mainNavigation as $navItem): ?>
                    <?php
                    $hasChildren = !empty($navItem['children']);
                    $isCurrent = is_active_page($navItem['key'], $activePage);
                    ?>

                    <li class="nav__item<?= $hasChildren ? ' has-menu' : ''; ?>">
                        <a
                            class="nav__link<?= active_class($navItem['key'], $activePage); ?>"
                            href="<?= e(site_url($navItem['url'])); ?>"
                            <?= $isCurrent ? 'aria-current="page"' : ''; ?>
                            <?= $hasChildren ? 'aria-haspopup="true"' : ''; ?>
                        >
                            <?= e($navItem['label']); ?>

                            <?php if ($hasChildren): ?>
                                <svg class="ic" aria-hidden="true">
                                    <use href="#i-chevron-down"></use>
                                </svg>
                            <?php endif; ?>
                        </a>

                        <?php if ($hasChildren): ?>
                            <div class="dropdown" aria-label="<?= e($navItem['label']); ?>">
                                <?php foreach ($navItem['children'] as $child): ?>
                                    <a
                                        class="dropdown__item"
                                        href="<?= e(site_url($child['url'])); ?>"
                                    >
                                        <span class="dropdown__icon">
                                            <svg class="ic" aria-hidden="true">
                                                <use href="#i-<?= e($child['icon']); ?>"></use>
                                            </svg>
                                        </span>

                                        <span>
                                            <strong><?= e($child['label']); ?></strong>
                                            <span><?= e($child['description']); ?></span>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header__actions">

            <a class="btn btn--ghost btn--sm btn--panel" target="_blank" href="https://rahpouyan.wschool.ir/Panel">
            <svg class="ic"><use href="#i-user"/></svg>
            ورود به پنل
            </a>

            <a class="btn btn--dark btn--sm" href="<?= e(site_url('register.php')); ?>">
                <span class="dot" aria-hidden="true"></span>
                پیش‌ثبت‌نام
            </a>

            <button
                class="burger"
                type="button"
                id="menuOpen"
                aria-label="باز کردن منو"
                aria-expanded="false"
                aria-controls="mobileMenu"
            >
                <svg class="ic" aria-hidden="true">
                    <use href="#i-menu"></use>
                </svg>
            </button>
        </div>
    </div>
</header>

<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <div class="mobile-menu__top">
        <a class="brand" href="<?= e(site_url('index.php')); ?>">
            <img
                class="brand__mark"
                src="<?= e(asset_url('img/logo-pvesal.png')); ?>"
                alt=""
                width="46"
                height="46"
            >

            <span class="brand__text">
                <small>مجتمع آموزشی</small>
                <strong>شهدای رهپویان وصال</strong>
            </span>
        </a>

        <button
            class="icon-btn"
            type="button"
            id="menuClose"
            aria-label="بستن منو"
        >
            <svg class="ic" aria-hidden="true">
                <use href="#i-close"></use>
            </svg>
        </button>
    </div>

    <nav aria-label="منوی موبایل">
        <ul class="mobile-menu__list">
            <?php foreach ($mainNavigation as $index => $navItem): ?>
                <?php $hasChildren = !empty($navItem['children']); ?>

                <li>
                    <?php if ($hasChildren): ?>
                        <button
                            type="button"
                            data-submenu="#mobileSubmenu<?= e((string) $index); ?>"
                            aria-expanded="false"
                        >
                            <?= e($navItem['label']); ?>

                            <svg class="ic" aria-hidden="true">
                                <use href="#i-chevron-down"></use>
                            </svg>
                        </button>

                        <div
                            class="mobile-menu__sub"
                            id="mobileSubmenu<?= e((string) $index); ?>"
                        >
                            <a href="<?= e(site_url($navItem['url'])); ?>">
                                همه مقاطع
                            </a>

                            <?php foreach ($navItem['children'] as $child): ?>
                                <a href="<?= e(site_url($child['url'])); ?>">
                                    <?= e($child['label']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <a href="<?= e(site_url($navItem['url'])); ?>">
                            <?= e($navItem['label']); ?>

                            <svg class="ic" aria-hidden="true">
                                <use href="#i-arrow-left"></use>
                            </svg>
                        </a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="mobile-menu__actions">
        <a class="btn btn--ghost btn--block" href="tel:+98<?= e(ltrim(MAIN_PHONE, '0')); ?>">
            <svg class="ic" aria-hidden="true">
                <use href="#i-phone"></use>
            </svg>
            <?= e(MAIN_PHONE_DISPLAY); ?>
        </a>

        <a class="btn btn--dark btn--block" href="<?= e(site_url('register.php')); ?>">
            <span class="dot" aria-hidden="true"></span>
            پیش‌ثبت‌نام سال تحصیلی
        </a>
    </div>

    <p class="mobile-menu__note">
        شیراز، شعب پسرانه و دخترانه، از پیش‌دبستانی تا متوسطه دوم
    </p>
</div>

<main id="main-content">