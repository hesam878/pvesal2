<?php
declare(strict_types=1);

$pageTitle = 'امکانات آموزشی';
$pageDescription = 'معرفی امکانات آموزشی، آزمایشگاه، کارگاه رباتیک، کتابخانه، فضای ورزشی، مشاوره و استودیو رسانه مجتمع رهپویان وصال.';
$activePage = 'facilities';
$bodyClass = 'page-facilities';
$canonicalPath = 'facilities.php';

require_once __DIR__ . '/includes/header.php';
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

                    <span aria-current="page">امکانات آموزشی</span>
                </nav>

                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    امکانات مجتمع
                </span>

                <h1 class="inner-hero__title">
                    محیطی برای
                    <span>تجربه و یادگیری</span>
                </h1>

                <p class="inner-hero__lead">
                    فضای آموزشی زمانی اثرگذار است که دانش‌آموز بتواند آموخته‌هایش
                    را آزمایش کند، بسازد، ارائه دهد و در فعالیت‌های گروهی به کار
                    بگیرد.
                </p>

                <div class="inner-hero__actions">
                    <a class="btn btn--lime" href="#facilities-list">
                        مشاهده امکانات
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>

                    <a
                        class="inner-hero__link"
                        href="<?= e(site_url('register.php')); ?>"
                    >
                        درخواست بازدید
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-arrow-left"></use>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="inner-hero__visual reveal" style="--d: 100ms">
                <div class="inner-hero__image">
                    <img
                        src="<?= e(asset_url('img/facilities-hero.jpg')); ?>"
                        alt="فعالیت علمی و عملی دانش‌آموزان در مدرسه"
                        fetchpriority="high"
                        onerror="this.src='<?= e(asset_url('img/classroom.jpg')); ?>'"
                    >
                </div>

                <div class="floating-stat floating-stat--top">
                    <strong>۶+</strong>
                    <span>فضای آموزشی و مهارتی</span>
                </div>

                <div class="floating-stat floating-stat--bottom">
                    <span class="floating-stat__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-flask"></use>
                        </svg>
                    </span>

                    <span>
                        <strong>یادگیری عملی</strong>
                        <small>از آزمایشگاه تا کارگاه رباتیک</small>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="facilities-list">
    <div class="container">
        <div class="section-head reveal">
            <div class="section-head__text">
                <span class="kicker">
                    <span class="hash">#</span>
                    فضای یادگیری
                </span>

                <h2 class="h2">
                    امکاناتی فراتر از
                    <span class="accent">کلاس درس</span>
                </h2>

                <p class="lead">
                    امکانات هر شعبه با توجه به مقطع و برنامه آموزشی آن استفاده
                    می‌شود. برای اطلاع از امکانات دقیق هر شعبه با دفتر مجتمع تماس
                    بگیرید.
                </p>
            </div>
        </div>

        <div class="facility-showcase">
            <article class="facility-card facility-card--wide facility-card--image reveal">
                <img
                    src="<?= e(asset_url('img/classroom.jpg')); ?>"
                    alt="دانش‌آموزان در حال انجام فعالیت عملی گروهی"
                    loading="lazy"
                >

                <div class="facility-card__content">
                    <span class="kicker kicker--dark">
                        <span class="hash">#</span>
                        یادگیری فعال
                    </span>

                    <h2>فضای کار گروهی و پروژه‌های دانش‌آموزی</h2>

                    <p>
                        محیطی برای ساختن، آزمایش‌کردن، گفت‌وگو و ارائه نتیجه
                        فعالیت‌های علمی و مهارتی.
                    </p>
                </div>
            </article>

            <article class="facility-card facility-card--dark reveal" style="--d: 70ms">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-flask"></use>
                        </svg>
                    </span>

                    <h3>آزمایشگاه علوم</h3>

                    <p>
                        اجرای آزمایش‌های متناسب با برنامه درسی برای مشاهده مستقیم
                        مفاهیم علوم، فیزیک، شیمی و زیست‌شناسی.
                    </p>
                </div>
            </article>

            <article class="facility-card reveal">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-settings"></use>
                        </svg>
                    </span>

                    <h3>کارگاه رباتیک و فناوری</h3>

                    <p>
                        آشنایی با ساخت، طراحی، برنامه‌نویسی و حل مسئله از طریق
                        پروژه‌های گروهی و رقابت‌های دانش‌آموزی.
                    </p>
                </div>
            </article>

            <article class="facility-card reveal" style="--d: 70ms">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-book"></use>
                        </svg>
                    </span>

                    <h3>کتابخانه و فضای مطالعه</h3>

                    <p>
                        فضایی آرام برای مطالعه، پژوهش، فعالیت‌های کتاب‌خوانی و
                        دسترسی دانش‌آموزان به منابع مکمل.
                    </p>
                </div>
            </article>

            <article class="facility-card reveal" style="--d: 140ms">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-compass"></use>
                        </svg>
                    </span>

                    <h3>واحد مشاوره</h3>

                    <p>
                        همراهی در زمینه برنامه‌ریزی تحصیلی، هدایت تحصیلی، انتخاب
                        رشته و موضوعات فردی متناسب با سن دانش‌آموز.
                    </p>
                </div>
            </article>

            <article class="facility-card facility-card--dark reveal">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-trophy"></use>
                        </svg>
                    </span>

                    <h3>ورزش و فعالیت بدنی</h3>

                    <p>
                        برنامه‌های ورزشی، بازی‌های گروهی و مسابقات متناسب با
                        گروه‌های سنی برای تقویت سلامت و کار تیمی.
                    </p>
                </div>
            </article>

            <article class="facility-card reveal" style="--d: 70ms">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-video"></use>
                        </svg>
                    </span>

                    <h3>استودیو رسانه</h3>

                    <p>
                        آشنایی با تولید محتوای مسئولانه، سواد رسانه‌ای، عکاسی،
                        ویدئو و روایت فعالیت‌های دانش‌آموزی.
                    </p>
                </div>
            </article>

            <article class="facility-card reveal" style="--d: 140ms">
                <div class="facility-card__content">
                    <span class="facility-card__icon">
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-heart"></use>
                        </svg>
                    </span>

                    <h3>فضای فرهنگی و تربیتی</h3>

                    <p>
                        اجرای برنامه‌های فرهنگی، مناسبتی، تربیتی و گفت‌وگوهای
                        گروهی در محیطی متناسب با ارزش‌های مجتمع.
                    </p>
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
                    شیوه استفاده
                </span>

                <h2 class="h2">امکانات باید در خدمت یادگیری باشند.</h2>

                <p class="lead">
                    وجود تجهیزات به‌تنهایی کافی نیست. برنامه، مربی و فرصت استفاده
                    دانش‌آموز از آن‌ها تعیین‌کننده است.
                </p>
            </div>
        </div>

        <div class="facility-policy">
            <article class="reveal">
                <span>۰۱</span>
                <h3>متصل به برنامه درسی</h3>
                <p>
                    فعالیت آزمایشگاه و کارگاه در امتداد محتوای آموزشی و اهداف هر
                    پایه تعریف می‌شود.
                </p>
            </article>

            <article class="reveal" style="--d: 70ms">
                <span>۰۲</span>
                <h3>مشارکت واقعی دانش‌آموز</h3>
                <p>
                    دانش‌آموز فقط تماشاگر نیست؛ در اجرا، ساخت، آزمایش، گفت‌وگو و
                    ارائه مشارکت می‌کند.
                </p>
            </article>

            <article class="reveal" style="--d: 140ms">
                <span>۰۳</span>
                <h3>ایمنی و نظارت</h3>
                <p>
                    استفاده از تجهیزات با آموزش اولیه و حضور مربی یا دبیر مسئول
                    انجام می‌شود.
                </p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="level-features reveal">
            <div class="level-features__head">
                <span class="kicker kicker--dark">
                    <span class="hash">#</span>
                    تجربه دانش‌آموز
                </span>

                <h2 class="h2">
                    مدرسه‌ای برای
                    <span class="lime">دیدن، ساختن و تجربه‌کردن</span>
                </h2>

                <p>
                    فعالیت‌های عملی به دانش‌آموز کمک می‌کنند آموخته‌ها را بهتر
                    درک کند و مهارت‌های ضروری آینده را در موقعیت واقعی تمرین کند.
                </p>
            </div>

            <div class="level-features__grid">
                <article>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-flask"></use>
                    </svg>
                    <h3>مشاهده و آزمایش</h3>
                    <p>تبدیل مفهوم نظری به تجربه‌ای قابل مشاهده و بررسی.</p>
                </article>

                <article>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-settings"></use>
                    </svg>
                    <h3>طراحی و ساخت</h3>
                    <p>تبدیل ایده به نمونه و یادگیری از اصلاح و تکرار.</p>
                </article>

                <article>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-users"></use>
                    </svg>
                    <h3>همکاری گروهی</h3>
                    <p>تقسیم مسئولیت، گفت‌وگو و رسیدن به یک نتیجه مشترک.</p>
                </article>

                <article>
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-video"></use>
                    </svg>
                    <h3>ارائه و روایت</h3>
                    <p>توانایی توضیح فرایند، نتیجه و آموخته‌های هر پروژه.</p>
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
                    بازدید از مجتمع
                </span>

                <h2>امکانات شعبه موردنظر را از نزدیک ببینید.</h2>

                <p>
                    امکانات دقیق هر شعبه با توجه به مقاطع فعال متفاوت است. برای
                    دریافت اطلاعات و هماهنگی بازدید درخواست ثبت کنید.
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
                    اطلاعات شعب
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>