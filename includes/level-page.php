<?php
declare(strict_types=1);

if (!isset($levelPage) || !is_array($levelPage)) {
    http_response_code(500);
    exit('اطلاعات صفحه مقطع تعریف نشده است.');
}

$pageTitle = $levelPage['title'];
$pageDescription = $levelPage['meta_description'];
$activePage = $levelPage['active_page'];
$bodyClass = 'page-level-detail ' . $levelPage['body_class'];
$canonicalPath = $levelPage['canonical'];

require_once __DIR__ . '/header.php';
?>

<section class="level-hero">
    <div class="container">
        <div class="level-hero__panel">
            <div class="level-hero__content reveal">
                <nav class="breadcrumbs breadcrumbs--dark" aria-label="مسیر صفحه">
                    <a href="<?= e(site_url('index.php')); ?>">خانه</a>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-chevron-left"></use>
                    </svg>
                    <a href="<?= e(site_url('levels.php')); ?>">مقاطع تحصیلی</a>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-chevron-left"></use>
                    </svg>
                    <span aria-current="page"><?= e($levelPage['title']); ?></span>
                </nav>

                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    <?= e($levelPage['eyebrow']); ?>
                </span>

                <h1><?= e($levelPage['headline']); ?></h1>
                <p><?= e($levelPage['intro']); ?></p>

                <div class="level-hero__meta">
                    <?php foreach ($levelPage['hero_meta'] as $meta): ?>
                        <span>
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-<?= e($meta['icon']); ?>"></use>
                            </svg>
                            <?= e($meta['text']); ?>
                        </span>
                    <?php endforeach; ?>
                </div>

                <div class="level-hero__actions">
                    <a
                        class="btn btn--lime"
                        href="<?= e(site_url('register.php?level=' . urlencode($levelPage['form_value']))); ?>"
                    >
                        پیش‌ثبت‌نام این مقطع
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>

                    <a class="level-hero__phone" href="tel:+98<?= e(ltrim(MAIN_PHONE, '0')); ?>">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-phone"></use>
                        </svg>
                        <?= e(MAIN_PHONE_DISPLAY); ?>
                    </a>
                </div>
            </div>

            <div class="level-hero__media reveal" style="--d: 100ms">
                <img
                    src="<?= e(asset_url($levelPage['hero_image'])); ?>"
                    alt="<?= e($levelPage['hero_alt']); ?>"
                    fetchpriority="high"
                >

                <div class="level-hero__badge">
                    <small><?= e($levelPage['badge_label']); ?></small>
                    <strong><?= e($levelPage['badge_value']); ?></strong>
                </div>

                <div class="level-hero__caption">
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-heart"></use>
                    </svg>
                    <span><?= e($levelPage['image_caption']); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container level-intro">
        <div class="level-intro__content reveal">
            <span class="kicker">
                <span class="hash">#</span>
                رویکرد آموزشی
            </span>

            <h2 class="h2"><?= e($levelPage['approach_title']); ?></h2>

            <div class="rich-text">
                <?php foreach ($levelPage['approach_paragraphs'] as $paragraph): ?>
                    <p><?= e($paragraph); ?></p>
                <?php endforeach; ?>
            </div>

            <ul class="check-list">
                <?php foreach ($levelPage['approach_checks'] as $check): ?>
                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-check-circle"></use>
                        </svg>
                        <?= e($check); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <aside class="level-intro__aside reveal" style="--d: 100ms">
            <span class="level-intro__aside-icon">
                <svg class="ic" aria-hidden="true">
                    <use href="#i-compass"></use>
                </svg>
            </span>

            <h2><?= e($levelPage['aside_title']); ?></h2>
            <p><?= e($levelPage['aside_text']); ?></p>

            <div class="level-intro__aside-stats">
                <?php foreach ($levelPage['aside_stats'] as $stat): ?>
                    <div>
                        <strong><?= e($stat['value']); ?></strong>
                        <span><?= e($stat['label']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head reveal">
            <div class="section-head__text">
                <span class="kicker">
                    <span class="hash">#</span>
                    برنامه‌های این مقطع
                </span>

                <h2 class="h2"><?= e($levelPage['programs_title']); ?></h2>

                <p class="lead"><?= e($levelPage['programs_intro']); ?></p>
            </div>
        </div>

        <div class="program-grid">
            <?php foreach ($levelPage['programs'] as $index => $program): ?>
                <article
                    class="program-card reveal<?= !empty($program['accent']) ? ' program-card--accent' : ''; ?>"
                    style="--d: <?= e((string) ($index * 60)); ?>ms"
                >
                    <span class="program-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-<?= e($program['icon']); ?>"></use>
                        </svg>
                    </span>

                    <span class="program-card__number">
                        <?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?>
                    </span>

                    <h3><?= e($program['title']); ?></h3>
                    <p><?= e($program['description']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="level-features reveal">
            <div class="level-features__head">
                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    تجربه مدرسه
                </span>

                <h2 class="h2">
                    <?= e($levelPage['features_title']); ?>
                </h2>

                <p><?= e($levelPage['features_intro']); ?></p>
            </div>

            <div class="level-features__grid">
                <?php foreach ($levelPage['features'] as $feature): ?>
                    <article>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-<?= e($feature['icon']); ?>"></use>
                        </svg>
                        <h3><?= e($feature['title']); ?></h3>
                        <p><?= e($feature['description']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($levelPage['strands'])): ?>
    <section class="section section--tight">
        <div class="container">
            <div class="section-head reveal">
                <div class="section-head__text">
                    <span class="kicker">
                        <span class="hash">#</span>
                        رشته‌های تحصیلی
                    </span>

                    <h2 class="h2"><?= e($levelPage['strands_title']); ?></h2>
                    <p class="lead"><?= e($levelPage['strands_intro']); ?></p>
                </div>
            </div>

            <div class="strand-grid">
                <?php foreach ($levelPage['strands'] as $strand): ?>
                    <article class="strand-card reveal">
                        <span class="strand-card__icon">
                            <svg class="ic" aria-hidden="true">
                                <use href="#i-<?= e($strand['icon']); ?>"></use>
                            </svg>
                        </span>

                        <h3><?= e($strand['title']); ?></h3>
                        <p><?= e($strand['description']); ?></p>

                        <div class="strand-card__tags">
                            <?php foreach ($strand['tags'] as $tag): ?>
                                <span><?= e($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="section section--tight">
    <div class="container">
        <div class="level-process reveal">
            <div class="level-process__head">
                <span class="kicker">
                    <span class="hash">#</span>
                    فرایند پذیرش
                </span>

                <h2 class="h2">از آشنایی تا شروع مدرسه</h2>
                <p class="lead">
                    فرایند پذیرش با یک گفت‌وگوی کوتاه آغاز می‌شود تا بهترین شعبه و
                    برنامه متناسب با دانش‌آموز مشخص شود.
                </p>
            </div>

            <ol class="process-list">
                <li>
                    <span>۱</span>
                    <div>
                        <h3>ثبت درخواست</h3>
                        <p>تکمیل فرم کوتاه پیش‌ثبت‌نام توسط خانواده.</p>
                    </div>
                </li>

                <li>
                    <span>۲</span>
                    <div>
                        <h3>تماس مشاور</h3>
                        <p>بررسی مقطع، پایه، شعبه و پاسخ به پرسش‌های خانواده.</p>
                    </div>
                </li>

                <li>
                    <span>۳</span>
                    <div>
                        <h3>بازدید و گفت‌وگو</h3>
                        <p>آشنایی حضوری با فضای مدرسه و برنامه آموزشی.</p>
                    </div>
                </li>

                <li>
                    <span>۴</span>
                    <div>
                        <h3>تکمیل ثبت‌نام</h3>
                        <p>ارائه مدارک و نهایی‌کردن ثبت‌نام دانش‌آموز.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="simple-cta reveal">
            <div>
                <span class="kicker kicker--ink">
                    <span class="hash">#</span>
                    <?= e($levelPage['title']); ?>
                </span>

                <h2><?= e($levelPage['cta_title']); ?></h2>
                <p><?= e($levelPage['cta_text']); ?></p>
            </div>

            <div class="simple-cta__actions">
                <a
                    class="btn btn--dark"
                    href="<?= e(site_url('register.php?level=' . urlencode($levelPage['form_value']))); ?>"
                >
                    پیش‌ثبت‌نام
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

<?php require_once __DIR__ . '/footer.php'; ?>
