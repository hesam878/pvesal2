<?php
declare(strict_types=1);

$pageTitle = 'اخبار و رویدادها';
$pageDescription = 'آخرین اخبار، رویدادهای آموزشی، فعالیت‌های دانش‌آموزی و برنامه‌های مجتمع آموزشی شهدای رهپویان وصال.';
$activePage = 'news';
$bodyClass = 'page-news';
$canonicalPath = 'news.php';

require_once __DIR__ . '/includes/header.php';

$categories = ['همه'];

foreach ($newsItems as $newsItem) {
    $category = (string) ($newsItem['category'] ?? '');

    if ($category !== '' && !in_array($category, $categories, true)) {
        $categories[] = $category;
    }
}
?>

<section class="inner-hero">
    <div class="container">
        <div class="inner-hero__panel">
            <div class="inner-hero__content reveal">
                <nav class="breadcrumbs" aria-label="مسیر صفحه">
                    <a href="<?= e(site_url('index.php')); ?>">خانه</a>

                    <svg class="ic" aria-hidden="true">
                        <use href="#i-chevron-left"></use>
                    </svg>

                    <span aria-current="page">اخبار و رویدادها</span>
                </nav>

                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    از مجتمع چه خبر؟
                </span>

                <h1 class="inner-hero__title">
                    روایت روزهای
                    <span>مدرسه</span>
                </h1>

                <p class="inner-hero__lead">
                    گزارش فعالیت‌های آموزشی، فرهنگی، علمی و ورزشی دانش‌آموزان
                    رهپویان وصال را در این بخش دنبال کنید.
                </p>

                <div class="inner-hero__actions">
                    <a class="btn btn--lime" href="#news-list">
                        مشاهده آخرین اخبار
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="inner-hero__visual reveal" style="--d: 100ms">
                <div class="inner-hero__image">
                    <img
                        src="<?= e(asset_url('img/highschool.jpg')); ?>"
                        alt="فعالیت دانش‌آموزان مجتمع رهپویان وصال"
                        fetchpriority="high"
                    >
                </div>

                <div class="floating-stat floating-stat--top">
                    <strong><?= e((string) count($newsItems)); ?></strong>
                    <span>خبر منتشرشده</span>
                </div>

                <div class="floating-stat floating-stat--bottom">
                    <span class="floating-stat__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-calendar"></use>
                        </svg>
                    </span>

                    <span>
                        <strong>اخبار مدرسه</strong>
                        <small>آموزشی، فرهنگی و دانش‌آموزی</small>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="news-list">
    <div class="container">
        <div class="section-head reveal">
            <div class="section-head__text">
                <span class="kicker">
                    <span class="hash">#</span>
                    آخرین رویدادها
                </span>

                <h2 class="h2">خبرهای تازه رهپویان وصال</h2>

                <p class="lead">
                    دسته موردنظر را انتخاب کنید تا خبرهای مرتبط نمایش داده شوند.
                </p>
            </div>
        </div>

        <div
            class="news-filter reveal"
            role="group"
            aria-label="فیلتر اخبار بر اساس دسته‌بندی"
            data-news-filter
        >
            <?php foreach ($categories as $index => $category): ?>
                <button
                    type="button"
                    class="<?= $index === 0 ? 'is-active' : ''; ?>"
                    data-category="<?= e($category); ?>"
                    aria-pressed="<?= $index === 0 ? 'true' : 'false'; ?>"
                >
                    <?= e($category); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="news-archive" data-news-grid>
            <?php foreach ($newsItems as $index => $newsItem): ?>
                <article
                    class="news-card reveal"
                    style="--d: <?= e((string) (($index % 3) * 70)); ?>ms"
                    data-news-item
                    data-category="<?= e($newsItem['category']); ?>"
                >
                    <a
                        class="news-card__media"
                        href="<?= e(site_url('news-single.php?slug=' . urlencode($newsItem['slug']))); ?>"
                        aria-label="<?= e($newsItem['title']); ?>"
                    >
                        <img
                            src="<?= e(asset_url($newsItem['image'])); ?>"
                            alt="<?= e($newsItem['title']); ?>"
                            loading="lazy"
                        >

                        <span class="news-card__date">
                            <?= e($newsItem['date']); ?>
                        </span>
                    </a>

                    <div class="news-card__body">
                        <span class="news-card__cat">
                            <?= e($newsItem['category']); ?>
                        </span>

                        <h2>
                            <a href="<?= e(site_url('news-single.php?slug=' . urlencode($newsItem['slug']))); ?>">
                                <?= e($newsItem['title']); ?>
                            </a>
                        </h2>

                        <p><?= e($newsItem['excerpt']); ?></p>

                        <a
                            class="news-card__more"
                            href="<?= e(site_url('news-single.php?slug=' . urlencode($newsItem['slug']))); ?>"
                        >
                            خواندن خبر
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-arrow-left"></use>
                            </svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="news-empty" data-news-empty role="status">
            خبری در این دسته‌بندی پیدا نشد.
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="simple-cta reveal">
            <div>
                <span class="kicker kicker--ink">
                    <span class="hash">#</span>
                    آشنایی با مدرسه
                </span>

                <h2>فضای مدرسه را فقط از طریق خبرها نبینید.</h2>

                <p>
                    برای آشنایی نزدیک‌تر با محیط، برنامه‌های آموزشی و شعب مجتمع،
                    درخواست بازدید خود را ثبت کنید.
                </p>
            </div>

            <div class="simple-cta__actions">
                <a class="btn btn--dark" href="<?= e(site_url('register.php')); ?>">
                    درخواست بازدید
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-arrow-left"></use>
                    </svg>
                </a>

                <a class="btn btn--ghost" href="<?= e(site_url('contact.php')); ?>">
                    تماس با مجتمع
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>