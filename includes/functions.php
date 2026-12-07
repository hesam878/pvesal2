<?php
declare(strict_types=1);

/**
 * جلوگیری از حملات XSS هنگام چاپ متن.
 */
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * تشخیص فعال بودن آیتم منو.
 */
function is_active_page(string $menuKey, string $activePage): bool
{
    if ($menuKey === $activePage) {
        return true;
    }

    $levelPages = [
        'preschool',
        'elementary',
        'middle-school',
        'high-school',
    ];

    return $menuKey === 'levels' && in_array($activePage, $levelPages, true);
}

/**
 * تولید کلاس فعال منو.
 */
function active_class(string $menuKey, string $activePage): string
{
    return is_active_page($menuKey, $activePage) ? ' is-active' : '';
}

/**
 * جست‌وجوی خبر بر اساس slug.
 */
function find_news_by_slug(array $newsItems, string $slug): ?array
{
    foreach ($newsItems as $newsItem) {
        if (($newsItem['slug'] ?? '') === $slug) {
            return $newsItem;
        }
    }

    return null;
}

/**
 * تولید عنوان کامل صفحه.
 */
function page_title(string $title = ''): string
{
    if ($title === '') {
        return SITE_NAME;
    }

    return $title . ' | ' . SITE_NAME;
}

/**
 * خلاصه‌کردن متن با پشتیبانی از UTF-8.
 */
function excerpt(string $text, int $length = 140): string
{
    $text = trim(strip_tags($text));

    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }

    return rtrim(mb_substr($text, 0, $length, 'UTF-8')) . '…';
}

/**
 * انتقال امن کاربر به مسیر داخلی.
 */
function redirect(string $path, int $statusCode = 302): never
{
    header('Location: ' . site_url($path), true, $statusCode);
    exit;
}

/**
 * دریافت مقدار متنی از POST.
 */
function post_value(string $key): string
{
    $value = $_POST[$key] ?? '';

    if (!is_string($value)) {
        return '';
    }

    return trim($value);
}

/**
 * تبدیل ارقام فارسی و عربی به انگلیسی.
 */
function normalise_digits(string $value): string
{
    $persian = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    $arabic  = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
    $english = ['0','1','2','3','4','5','6','7','8','9'];

    return str_replace(
        array_merge($persian, $arabic),
        array_merge($english, $english),
        $value
    );
}

/**
 * اعتبارسنجی شماره موبایل یا تلفن ایران.
 */
function is_valid_phone(string $phone): bool
{
    $phone = normalise_digits($phone);
    $phone = preg_replace('/[^\d+]/', '', $phone) ?? '';

    return (bool) preg_match('/^(?:\+98|0098|0)?(?:9\d{9}|7\d{7,9})$/', $phone);
}

/**
 * دریافت خطاهای فلش از Session.
 */
function flash(string $key, ?string $value = null): ?string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }

    $message = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return is_string($message) ? $message : null;
}