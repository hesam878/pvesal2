<?php
declare(strict_types=1);

$pageTitle = 'درباره مجتمع';
$pageDescription = 'آشنایی با مجتمع آموزشی شهدای رهپویان وصال، رویکرد تربیتی، مسیر آموزشی، ارزش‌ها و شعب مجتمع در شیراز.';
$activePage = 'about';
$bodyClass = 'page-about';
$canonicalPath = 'about.php';

require_once __DIR__ . '/includes/header.php';
?>

<section class="inner-hero inner-hero--about">
    <div class="container">
        <div class="inner-hero__panel">
            <div class="inner-hero__content reveal">
                <nav class="breadcrumbs" aria-label="مسیر صفحه">
                    <a href="<?= e(site_url('index.php')); ?>">خانه</a>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-chevron-left"></use>
                    </svg>
                    <span aria-current="page">درباره مجتمع</span>
                </nav>

                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    درباره رهپویان وصال
                </span>

                <h1 class="inner-hero__title">
                    مدرسه‌ای برای ساختن
                    <span>انسان و آینده</span>
                </h1>

                <p class="inner-hero__lead">
                    رهپویان وصال از سال ۱۳۸۶ با رویکردی تربیت‌محور فعالیت می‌کند؛
                    جایی که آموزش علمی، رشد شخصیتی، مهارت‌های زندگی و هویت فرهنگی
                    در کنار یکدیگر معنا پیدا می‌کنند.
                </p>

                <div class="inner-hero__actions">
                    <a class="btn btn--lime" href="<?= e(site_url('register.php')); ?>">
                        درخواست مشاوره و بازدید
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>

                    <a class="inner-hero__link" href="#story">
                        داستان مجتمع
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="inner-hero__visual reveal" style="--d: 100ms">
                <div class="inner-hero__image">
                    <img
                        src="<?= e(asset_url('img/classroom.jpg')); ?>"
                        alt="فعالیت گروهی دانش‌آموزان مجتمع رهپویان وصال"
                        fetchpriority="high"
                    >
                </div>

                <div class="floating-stat floating-stat--top">
                    <strong>+۱۸</strong>
                    <span>سال تجربه آموزشی</span>
                </div>

                <div class="floating-stat floating-stat--bottom">
                    <span class="floating-stat__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-users"></use>
                        </svg>
                    </span>
                    <span>
                        <strong>شعب پسرانه و دخترانه</strong>
                        <small>از پیش‌دبستانی تا متوسطه دوم</small>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="story">
    <div class="container about-story">
        <div class="about-story__content reveal">
            <span class="kicker">
                <span class="hash">#</span>
                داستان ما
            </span>

            <h2 class="h2">
                مسیر <span class="accent">حیات طیبه</span> از مدرسه آغاز می‌شود.
            </h2>

            <div class="rich-text">
                <p>
                    مجتمع آموزشی شهدای رهپویان وصال با این باور شکل گرفت که مدرسه
                    نباید فقط محلی برای انتقال مطالب کتاب‌های درسی باشد. دانش‌آموز
                    باید در محیط مدرسه فرصت پرسیدن، تجربه‌کردن، اشتباه‌کردن، کشف
                    استعداد و پذیرفتن مسئولیت را داشته باشد.
                </p>

                <p>
                    برنامه‌های آموزشی مجتمع در کنار فعالیت‌های فرهنگی، تربیتی،
                    ورزشی، هنری و مهارتی طراحی می‌شوند. معلمان و مربیان نیز مسیر
                    رشد هر دانش‌آموز را با توجه به سن، توانایی‌ها و نیازهای او دنبال
                    می‌کنند.
                </p>
            </div>

            <div class="about-story__signature">
                <span class="about-story__signature-mark">رو</span>
                <span>
                    <strong>مجتمع آموزشی شهدای رهپویان وصال</strong>
                    <small>فعال در شیراز از سال ۱۳۸۶</small>
                </span>
            </div>
        </div>

        <div class="about-timeline reveal" style="--d: 100ms">
            <article class="timeline-card">
                <span class="timeline-card__year">۱۳۸۶</span>
                <div>
                    <h3>آغاز مسیر آموزشی</h3>
                    <p>شروع فعالیت با هدف ایجاد یک محیط آموزشی و تربیتی منسجم.</p>
                </div>
            </article>

            <article class="timeline-card">
                <span class="timeline-card__year">رشد</span>
                <div>
                    <h3>توسعه مقاطع و شعب</h3>
                    <p>گسترش خدمات از پیش‌دبستانی تا متوسطه دوم برای دانش‌آموزان دختر و پسر.</p>
                </div>
            </article>

            <article class="timeline-card timeline-card--accent">
                <span class="timeline-card__year">امروز</span>
                <div>
                    <h3>آموزش برای زندگی</h3>
                    <p>ترکیب آموزش علمی، تربیت، فناوری، هنر، ورزش و مهارت‌های فردی.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head reveal">
            <div class="section-head__text">
                <span class="kicker">
                    <span class="hash">#</span>
                    ارزش‌های ما
                </span>

                <h2 class="h2">چه چیزی مسیر ما را مشخص می‌کند؟</h2>

                <p class="lead">
                    تصمیم‌های آموزشی و تربیتی مجتمع بر چهار اصل روشن استوار است.
                </p>
            </div>
        </div>

        <div class="value-grid">
            <article class="value-card reveal">
                <span class="value-card__number">۰۱</span>
                <span class="value-card__icon">
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-heart"></use>
                    </svg>
                </span>
                <h3>تربیت همراه با احترام</h3>
                <p>
                    ایجاد رابطه‌ای محترمانه میان دانش‌آموز، خانواده، معلم و مربی
                    برای رشد شخصیت و مسئولیت‌پذیری.
                </p>
            </article>

            <article class="value-card reveal" style="--d: 70ms">
                <span class="value-card__number">۰۲</span>
                <span class="value-card__icon">
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-book"></use>
                    </svg>
                </span>
                <h3>یادگیری عمیق</h3>
                <p>
                    عبور از حفظ‌کردن مطالب و حرکت به سمت فهم، تجربه، پرسشگری و
                    کاربرد آموخته‌ها.
                </p>
            </article>

            <article class="value-card reveal" style="--d: 140ms">
                <span class="value-card__number">۰۳</span>
                <span class="value-card__icon">
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-compass"></use>
                    </svg>
                </span>
                <h3>شناخت مسیر فردی</h3>
                <p>
                    توجه به تفاوت‌های فردی و کمک به هر دانش‌آموز برای شناخت
                    توانایی‌ها، علایق و مسیر آینده.
                </p>
            </article>

            <article class="value-card value-card--dark reveal" style="--d: 210ms">
                <span class="value-card__number">۰۴</span>
                <span class="value-card__icon">
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-users"></use>
                    </svg>
                </span>
                <h3>همراهی با خانواده</h3>
                <p>
                    ارتباط مستمر با والدین و تصمیم‌گیری مشترک درباره مسائل آموزشی،
                    تربیتی و فردی دانش‌آموز.
                </p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="mission-panel reveal">
            <div class="mission-panel__content">
                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    مأموریت ما
                </span>

                <h2 class="h2">
                    دانش‌آموزی آگاه، توانمند و
                    <span class="lime">مسئول</span>
                </h2>

                <p>
                    هدف ما پرورش دانش‌آموزی است که علاوه بر موفقیت علمی، توانایی
                    تصمیم‌گیری، کار گروهی، ارتباط مؤثر، حل مسئله و مواجهه مسئولانه
                    با جامعه را داشته باشد.
                </p>

                <ul class="check-list check-list--dark">
                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-check-circle"></use>
                        </svg>
                        برنامه آموزشی منظم و متناسب با هر مقطع
                    </li>
                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-check-circle"></use>
                        </svg>
                        فعالیت‌های تربیتی، فرهنگی و اجتماعی
                    </li>
                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-check-circle"></use>
                        </svg>
                        مشاوره فردی و هدایت تحصیلی
                    </li>
                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-check-circle"></use>
                        </svg>
                        ارتباط مستمر با خانواده
                    </li>
                </ul>
            </div>

            <div class="mission-panel__quote">
                <svg class="ic mission-panel__quote-icon" aria-hidden="true">
                    <use href="#i-heart"></use>
                </svg>

                <blockquote>
                    آموزش زمانی ارزشمند است که به دانش‌آموز کمک کند خودش، جامعه و
                    مسئولیتش در برابر آینده را بهتر بشناسد.
                </blockquote>

                <span>رویکرد آموزشی رهپویان وصال</span>
            </div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head reveal">
            <div class="section-head__text">
                <span class="kicker">
                    <span class="hash">#</span>
                    شعب مجتمع
                </span>

                <h2 class="h2">در نقاط مختلف شیراز همراه شما هستیم.</h2>

                <p class="lead">
                    برای دریافت اطلاعات پذیرش، انتخاب مقطع و هماهنگی بازدید با
                    دفتر مجتمع تماس بگیرید.
                </p>
            </div>

            <a class="btn btn--ghost" href="<?= e(site_url('contact.php')); ?>">
                اطلاعات تماس کامل
                <svg class="ic" aria-hidden="true">
                    <use href="#i-arrow-left"></use>
                </svg>
            </a>
        </div>

        <div class="branch-grid">
            <?php foreach ($branches as $branch): ?>
                <article class="branch-card reveal">
                    <span class="branch-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-location"></use>
                        </svg>
                    </span>

                    <h3><?= e($branch['title']); ?></h3>
                    <p><?= e($branch['address']); ?></p>

                    <?php if ($branch['phone'] !== ''): ?>
                        <span class="branch-card__phone">
                            <?= e($branch['phone']); ?>
                        </span>
                    <?php endif; ?>

                    <a
                        class="link-arrow"
                        href="<?= e($branch['map_url']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        مشاهده مسیر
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
        <div class="simple-cta reveal">
            <div>
                <span class="kicker kicker--ink">
                    <span class="hash">#</span>
                    یک قدم نزدیک‌تر
                </span>

                <h2>فضای مدرسه را از نزدیک ببینید.</h2>

                <p>
                    برای انتخاب شعبه مناسب و آشنایی با برنامه‌های آموزشی، درخواست
                    مشاوره و بازدید ثبت کنید.
                </p>
            </div>

            <div class="simple-cta__actions">
                <a class="btn btn--dark" href="<?= e(site_url('register.php')); ?>">
                    ثبت درخواست بازدید
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-arrow-left"></use>
                    </svg>
                </a>

                <a class="btn btn--ghost" href="tel:+98<?= e(ltrim(MAIN_PHONE, '0')); ?>">
                    <?= e(MAIN_PHONE_DISPLAY); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>