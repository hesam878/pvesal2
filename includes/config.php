<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| تنظیمات اصلی سایت
|--------------------------------------------------------------------------
*/

const SITE_NAME = 'مجتمع آموزشی شهدای رهپویان وصال';
const SITE_SHORT_NAME = 'رهپویان وصال';
const SITE_DESCRIPTION = 'مجتمع آموزشی شهدای رهپویان وصال شیراز؛ از پیش‌دبستانی تا متوسطه دوم در شعب پسرانه و دخترانه.';
const SITE_LANGUAGE = 'fa';
const SITE_DIRECTION = 'rtl';

/*
|--------------------------------------------------------------------------
| آدرس پایه
|--------------------------------------------------------------------------
|
| اگر پروژه داخل پوشه‌ای مثل pvesal روی localhost قرار دارد:
| BASE_URL را برابر /pvesal قرار دهید.
|
| اگر پروژه مستقیماً روی دامنه اجرا می‌شود:
| مقدار آن را خالی بگذارید.
|
*/

const BASE_URL = '/pvesal';

/*
|--------------------------------------------------------------------------
| اطلاعات تماس
|--------------------------------------------------------------------------
*/

const MAIN_PHONE = '07132363307';
const MAIN_PHONE_DISPLAY = '۰۷۱-۳۲۳۶۳۳۰۷';
const MOBILE_PHONE = '09172891139';
const MOBILE_PHONE_DISPLAY = '۰۹۱۷۲۸۹۱۱۳۹';
const WORKING_HOURS = 'شنبه تا چهارشنبه، ساعت ۸ تا ۱۶';

/*
|--------------------------------------------------------------------------
| توابع مسیر
|--------------------------------------------------------------------------
*/

function site_url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base !== '' ? $base . '/' : '/';
    }

    return ($base !== '' ? $base : '') . '/' . $path;
}

function absolute_url(string $path = ''): string
{
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return $scheme . '://' . $host . site_url($path);
}

function asset_url(string $path): string
{
    return site_url('assets/' . ltrim($path, '/'));
}