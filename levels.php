<?php
declare(strict_types=1);

$pageTitle = 'مقاطع تحصیلی';
$pageDescription = 'معرفی مقاطع پیش‌دبستانی، دبستان، متوسطه اول و متوسطه دوم مجتمع آموزشی شهدای رهپویان وصال.';
$activePage = 'levels';
$bodyClass = 'page-levels';
$canonicalPath = 'levels.php';

require_once __DIR__ . '/includes/header.php';
?>

<section class="inner-hero inner-hero--levels">
    <div class="container">
        <div class="inner-hero__panel">
            <div class="inner-hero__content reveal">
                <nav class="breadcrumbs" aria-label="مسیر صفحه">
                    <a href="<?= e(site_url('index.php')); ?>">خانه</a>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-chevron-left"></use>
                    </svg>
                    <span aria-current="page">مقاطع تحصیلی</span>
                </nav>

                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    مسیر آموزشی کامل
                </span>

                <h1 class="inner-hero__title">
                    از اولین تجربه یادگیری
                    <span>تا انتخاب آینده</span>
                </h1>

                <p class="inner-hero__lead">
                    برنامه آموزشی هر مقطع با توجه به ویژگی‌های سنی، نیازهای رشدی
                    و اهداف علمی دانش‌آموز طراحی شده است.
                </p>

                <div class="inner-hero__actions">
                    <a class="btn btn--lime" href="#all-levels">
                        مشاهده مقاطع
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>

                    <a class="inner-hero__link" href="<?= e(site_url('register.php')); ?>">
                        مشاوره انتخاب مقطع
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="levels-orbit reveal" style="--d: 100ms" aria-hidden="true">
                <div class="levels-orbit__center">
                    <img
                        src="<?= e(asset_url('img/logo-pvesal.png')); ?>"
                        alt=""
                        width="72"
                        height="72"
                    >
                    <strong>مسیر رشد</strong>
                    <span>۴ مقطع پیوسته</span>
                </div>

                <span class="levels-orbit__item levels-orbit__item--one">
                    پیش‌دبستانی
                </span>
                <span class="levels-orbit__item levels-orbit__item--two">
                    دبستان
                </span>
                <span class="levels-orbit__item levels-orbit__item--three">
                    متوسطه اول
                </span>
                <span class="levels-orbit__item levels-orbit__item--four">
                    متوسطه دوم
                </span>
            </div>
        </div>
    </div>
</section>

<section class="section" id="all-levels">
    <div class="container">
        <div class="section-head reveal">
            <div class="section-head__text">
                <span class="kicker">
                    <span class="hash">#</span>
                    مقاطع تحصیلی
                </span>

                <h2 class="h2">
                    برنامه‌ای متناسب با
                    <span class="accent">هر مرحله از رشد</span>
                </h2>

                <p class="lead">
                    برای مشاهده برنامه‌ها، امکانات و رویکرد هر مقطع، صفحه اختصاصی
                    آن را باز کنید.
                </p>
            </div>
        </div>

        <div class="levels-list">
            <?php foreach ($educationLevels as $key => $level): ?>
                <article class="level-row reveal">
                    <a
                        class="level-row__image"
                        href="<?= e(site_url($level['url'])); ?>"
                        aria-label="<?= e('مشاهده مقطع ' . $level['title']); ?>"
                    >
                        <img
                            src="<?= e(asset_url($level['image'])); ?>"
                            alt="<?= e($level['title']); ?>"
                            loading="lazy"
                        >
                        <span><?= e($level['number']); ?></span>
                    </a>

                    <div class="level-row__content">
                        <span class="level-row__age">
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-clock"></use>
                            </svg>
                            <?= e($level['age']); ?>
                        </span>

                        <h2>
                            <a href="<?= e(site_url($level['url'])); ?>">
                                <?= e($level['title']); ?>
                            </a>
                        </h2>

                        <p><?= e($level['description']); ?></p>

                        <div class="level-row__tags">
                            <?php foreach ($level['tags'] as $tag): ?>
                                <span><?= e($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <a
                        class="level-row__action"
                        href="<?= e(site_url($level['url'])); ?>"
                        aria-label="<?= e('اطلاعات کامل ' . $level['title']); ?>"
                    >
                        <span>اطلاعات کامل</span>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="education-path reveal">
            <div class="education-path__head">
                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    یک مسیر پیوسته
                </span>

                <h2 class="h2">
                    رشد دانش‌آموز را
                    <span class="lime">مرحله‌به‌مرحله</span>
                    دنبال می‌کنیم.
                </h2>

                <p>
                    هدف هر مقطع فقط آماده‌کردن دانش‌آموز برای پایه بعدی نیست؛
                    برنامه‌ها برای ساختن مهارت‌هایی طراحی شده‌اند که در تمام مسیر
                    زندگی کاربرد دارند.
                </p>
            </div>

            <div class="education-path__steps">
                <article>
                    <span>۰۱</span>
                    <h3>کشف و تجربه</h3>
                    <p>بازی، مشاهده، پرسشگری و تجربه‌های اولیه یادگیری.</p>
                </article>

                <article>
                    <span>۰۲</span>
                    <h3>ساختن پایه‌ها</h3>
                    <p>تقویت سواد پایه، نظم فردی و عادت‌های درست یادگیری.</p>
                </article>

                <article>
                    <span>۰۳</span>
                    <h3>شناخت استعداد</h3>
                    <p>کشف علایق، توانایی‌ها و آمادگی برای انتخاب مسیر.</p>
                </article>

                <article>
                    <span>۰۴</span>
                    <h3>انتخاب آگاهانه</h3>
                    <p>برنامه تخصصی رشته، کنکور، دانشگاه و آینده شغلی.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="simple-cta reveal">
            <div>
                <span class="kicker kicker--ink">
                    <span class="hash">#</span>
                    انتخاب مقطع
                </span>
                <h2>برای انتخاب شعبه یا مقطع مناسب نیاز به راهنمایی دارید؟</h2>
                <p>
                    مشخصات دانش‌آموز را ثبت کنید تا مشاور مجتمع برای راهنمایی و
                    هماهنگی بازدید با شما تماس بگیرد.
                </p>
            </div>

            <div class="simple-cta__actions">
                <a class="btn btn--dark" href="<?= e(site_url('register.php')); ?>">
                    دریافت مشاوره
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-arrow-left"></use>
                    </svg>
                </a>

                <a class="btn btn--ghost" href="<?= e(site_url('contact.php')); ?>">
                    مشاهده شعب
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
فایل includes/level-page.php
