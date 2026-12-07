<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug'])
    ? trim($_GET['slug'])
    : '';

$newsItem = find_news_by_slug($newsItems, $slug);

if ($newsItem === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $newsItem['title'];
$pageDescription = excerpt($newsItem['excerpt'], 155);
$activePage = 'news';
$bodyClass = 'page-news-single';
$canonicalPath = 'news-single.php?slug=' . urlencode($newsItem['slug']);

$relatedNews = array_values(array_filter(
    $newsItems,
    static fn(array $item): bool => $item['slug'] !== $newsItem['slug']
));

$relatedNews = array_slice($relatedNews, 0, 3);

require_once __DIR__ . '/includes/header.php';
?>

<article>
    <header class="article-hero">
        <div class="container">
            <div class="article-hero__grid">
                <div class="article-hero__content reveal">
                    <nav class="breadcrumbs breadcrumbs--light" aria-label="مسیر صفحه">
                        <a href="<?= e(site_url('index.php')); ?>">خانه</a>

                        <svg class="ic" aria-hidden="true">
                            <use href="#i-chevron-left"></use>
                        </svg>

                        <a href="<?= e(site_url('news.php')); ?>">اخبار</a>

                        <svg class="ic" aria-hidden="true">
                            <use href="#i-chevron-left"></use>
                        </svg>

                        <span aria-current="page">
                            <?= e($newsItem['title']); ?>
                        </span>
                    </nav>

                    <span class="article-hero__category">
                        <?= e($newsItem['category']); ?>
                    </span>

                    <h1><?= e($newsItem['title']); ?></h1>

                    <p class="article-hero__excerpt">
                        <?= e($newsItem['excerpt']); ?>
                    </p>

                    <div class="article-meta">
                        <span>
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-calendar"></use>
                            </svg>
                            <?= e($newsItem['date']); ?>
                        </span>

                        <span>
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-user"></use>
                            </svg>
                            <?= e($newsItem['author']); ?>
                        </span>
                    </div>
                </div>

                <figure class="article-hero__media reveal" style="--d: 100ms">
                    <img
                        src="<?= e(asset_url($newsItem['image'])); ?>"
                        alt="<?= e($newsItem['title']); ?>"
                        fetchpriority="high"
                    >
                </figure>
            </div>
        </div>
    </header>

    <div class="section">
        <div class="container article-layout">
            <div class="article-body reveal">
                <p><?= e($newsItem['content']); ?></p>

                <h2>یادگیری در یک تجربه واقعی</h2>

                <p>
                    فعالیت‌های علمی، فرهنگی و گروهی زمانی بیشترین اثر را دارند که
                    دانش‌آموز در تمام مراحل آن‌ها مشارکت کند. برنامه‌ریزی، تقسیم
                    مسئولیت، اجرا، اصلاح و ارائه نتیجه، هرکدام فرصتی برای یادگیری
                    مهارت‌های تازه هستند.
                </p>

                <p>
                    مربیان مجتمع در این برنامه‌ها تلاش می‌کنند نقش راهنما را داشته
                    باشند تا دانش‌آموزان بتوانند استقلال بیشتری در تصمیم‌گیری و
                    اجرای فعالیت‌ها پیدا کنند.
                </p>

                <blockquote class="article-quote">
                    هدف فقط رسیدن به نتیجه نهایی نیست؛ فرایندی که دانش‌آموز در آن
                    سؤال می‌پرسد، تجربه می‌کند و از اشتباه خود می‌آموزد، بخش اصلی
                    یادگیری است.
                </blockquote>

                <h2>مهارت‌هایی که در این مسیر تقویت می‌شوند</h2>

                <ul>
                    <li>کار گروهی و تقسیم مسئولیت میان اعضای گروه</li>
                    <li>مدیریت زمان و پیگیری مراحل انجام فعالیت</li>
                    <li>حل مسئله و اصلاح مسیر پس از مواجهه با خطا</li>
                    <li>ارائه نتیجه و توضیح تجربه برای دیگران</li>
                    <li>پذیرش مسئولیت فردی در یک فعالیت مشترک</li>
                </ul>

                <h3>همراهی خانواده و مدرسه</h3>

                <p>
                    گزارش فعالیت‌ها از طریق کانال‌های ارتباطی مجتمع در اختیار
                    خانواده‌ها قرار می‌گیرد. مشارکت والدین در گفت‌وگو درباره تجربه
                    دانش‌آموز، به تثبیت آموخته‌ها و افزایش انگیزه او کمک می‌کند.
                </p>
            </div>

            <aside class="article-sidebar">
                <section class="article-sidebar__card reveal">
                    <h2>اشتراک‌گذاری خبر</h2>

                    <div class="share-list">
                        <button
                            type="button"
                            data-copy-url
                            aria-label="کپی پیوند خبر"
                            title="کپی پیوند"
                        >
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-link"></use>
                            </svg>
                        </button>

                        <a
                            href="https://wa.me/?text=<?= rawurlencode($newsItem['title'] . ' ' . absolute_url('news-single.php?slug=' . $newsItem['slug'])); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="اشتراک‌گذاری در واتساپ"
                            title="واتساپ"
                        >
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-message"></use>
                            </svg>
                        </a>
                    </div>
                </section>

                <?php if ($relatedNews !== []): ?>
                    <section class="article-sidebar__card reveal">
                        <h2>خبرهای دیگر</h2>

                        <div class="related-news">
                            <?php foreach ($relatedNews as $related): ?>
                                <a href="<?= e(site_url('news-single.php?slug=' . urlencode($related['slug']))); ?>">
                                    <img
                                        src="<?= e(asset_url($related['image'])); ?>"
                                        alt=""
                                        loading="lazy"
                                    >

                                    <span>
                                        <strong><?= e($related['title']); ?></strong>
                                        <small><?= e($related['date']); ?></small>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <section class="article-sidebar__card reveal">
                    <h2>آشنایی با مجتمع</h2>

                    <p>
                        برای دریافت اطلاعات مقاطع، شعب و فرایند پذیرش با مشاوران
                        مجتمع در ارتباط باشید.
                    </p>

                    <a
                        class="btn btn--dark btn--block btn--sm"
                        href="<?= e(site_url('register.php')); ?>"
                    >
                        درخواست مشاوره
                    </a>
                </section>
            </aside>
        </div>
    </div>
</article>

<?php require_once __DIR__ . '/includes/footer.php'; ?>