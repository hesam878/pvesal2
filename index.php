<?php
declare(strict_types=1);

$pageTitle = 'مجتمع آموزشی شهدای رهپویان وصال | اینجا فقط یک مدرسه نیست';
$pageDescription = 'مجتمع آموزشی شهدای رهپویان وصال شیراز؛ تربیت محور، از پیش‌دبستانی تا متوسطه دوم، در چهار شعبه پسرانه و دخترانه.';
$activePage = 'home';
$bodyClass = 'page-home';
$canonicalPath = 'index.php';

require_once __DIR__ . '/includes/header.php';
?>



 

  <!-- mobile menu -->
  <div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <div class="mobile-menu__top">
      <a class="brand" href="#top">
        <img class="brand__mark" src="assets/img/logo-pvesal.png" alt="" width="44" height="44">
        <span class="brand__text">
          <small>مجتمع آموزشی</small>
          <strong>شهدای رهپویان وصال</strong>
        </span>
      </a>
      <button class="icon-btn" type="button" id="menuClose" aria-label="بستن منو">
        <svg class="ic"><use href="#i-close"/></svg>
      </button>
    </div>
    <ul class="mobile-menu__list">
      <li><a href="#top">خانه <svg class="ic"><use href="#i-arrow-left"/></svg></a></li>
      <li><a href="#about">درباره مجتمع <svg class="ic"><use href="#i-arrow-left"/></svg></a></li>
      <li>
        <button type="button" data-submenu="#mobileLevels" aria-expanded="false">
          مقاطع تحصیلی
          <svg class="ic"><use href="#i-chevron-down"/></svg>
        </button>
        <div class="mobile-menu__sub" id="mobileLevels">
          <a href="#levels">پیش‌دبستانی</a>
          <a href="#levels">دبستان</a>
          <a href="#levels">متوسطه اول</a>
          <a href="#levels">متوسطه دوم</a>
        </div>
      </li>
      <li><a href="#features">امکانات <svg class="ic"><use href="#i-arrow-left"/></svg></a></li>
      <li><a href="#news">اخبار <svg class="ic"><use href="#i-arrow-left"/></svg></a></li>
      <li><a href="#principal">ارتباط با مدیر <svg class="ic"><use href="#i-arrow-left"/></svg></a></li>
      <li><a href="#contact">تماس با ما <svg class="ic"><use href="#i-arrow-left"/></svg></a></li>
    </ul>
    <div class="mobile-menu__actions">
      <a class="btn btn--ghost btn--block" href="panel.html">
        <svg class="ic"><use href="#i-user"/></svg>
        ورود به پنل کاربری
      </a>
      <a class="btn btn--dark btn--block" href="#register" data-close-menu>
        <span class="dot" aria-hidden="true"></span>
        پیش‌ثبت‌نام سال تحصیلی
      </a>
    </div>
    <p class="mobile-menu__note">شیراز، چهار شعبه پسرانه و دخترانه — از سال ۱۳۸۶</p>
  </div>

  <main id="main">
    <!-- hero -->
    <section class="hero" aria-label="معرفی مجتمع">
      <div class="container">
        <div class="hero__grid">
          <article class="photo-card photo-card--girl reveal">
            <img src="assets/img/hero-girl.jpg" alt="دانش‌آموز دختر با روپوش سبز در راهروی روشن مدرسه" fetchpriority="high">
            <div class="photo-card__top">
              <span class="glass-chip"><svg class="ic"><use href="#i-users"/></svg> شعبه دخترانه</span>
              <a class="icon-btn icon-btn--glass" href="#levels" aria-label="مشاهده مقاطع تحصیلی">
                <svg class="ic"><use href="#i-arrow-left"/></svg>
              </a>
            </div>
            <span class="tag-pill tag-pill--girl">#حیات_طیبه</span>
            <div class="photo-card__foot">
              <span class="glass-chip">پیش‌دبستانی و دبستان</span>
              <span class="glass-chip">فضای امن و بانشاط</span>
            </div>
          </article>

          <div class="hero__center reveal" style="--d:90ms">
            <svg class="hero__squiggle" viewBox="0 0 320 140" fill="none" aria-hidden="true">
              <path d="M8 108C46 24 92 128 138 58c38-58 68 44 108-6 22-28 44-18 64-6" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="hero__eyebrow">
              <img class="hero__eyebrow-logo" src="assets/img/logo-pvesal.png" alt="" width="20" height="20">
              مجتمع آموزشی شهدای رهپویان وصال
            </span>
            <h1 class="hero__title">
              <span class="line">اینجا فقط</span>
              <span class="line">یک <span class="mark">مدرسه</span></span>
              <span class="line">نیست<span class="bang">!</span></span>
            </h1>
            <p class="hero__sub">
              از پیش‌دبستانی تا متوسطه دوم، در چهار شعبه پسرانه و دخترانه؛
              فرزند شما را برای زندگی و آینده آماده می‌کنیم.
            </p>
            <div class="hero__spacer"></div>
            <div class="hero__cta-row">
              <a class="hero-cta" href="#register">
                پیش‌ثبت‌نام
                <svg class="ic"><use href="#i-arrow-up-left"/></svg>
              </a>
              <a class="hero__secondary" href="#about">
                آشنایی با مجتمع
                <svg class="ic"><use href="#i-arrow-left"/></svg>
              </a>
            </div>
            <div class="hero__meta">
              <span><span class="live-dot" aria-hidden="true"></span> پذیرش سال تحصیلی ۱۴۰۵–۱۴۰۶</span>
              <span>شیراز • از سال ۱۳۸۶</span>
            </div>
          </div>

          <article class="photo-card photo-card--boy reveal" style="--d:160ms">
            <img src="assets/img/hero-boy.jpg" alt="دانش‌آموز پسر در آزمایشگاه مدرسه" loading="lazy">
            <div class="photo-card__top">
              <span class="glass-chip"><svg class="ic"><use href="#i-users"/></svg> شعبه پسرانه</span>
              <a class="icon-btn icon-btn--glass" href="#features" aria-label="مشاهده امکانات">
                <svg class="ic"><use href="#i-arrow-left"/></svg>
              </a>
            </div>
            <span class="tag-pill tag-pill--cream tag-pill--boy">#آینده_ساز</span>
            <div class="photo-card__foot">
              <span class="glass-chip">متوسطه اول و دوم</span>
              <span class="glass-chip">آزمایشگاه و کارگاه</span>
            </div>
          </article>
        </div>

        <div class="hero-stats reveal">
          <div class="stat"><b>+۱۸</b><span>سال تجربه آموزشی</span></div>
          <div class="stat"><b>۴</b><span>شعبه پسرانه و دخترانه</span></div>
          <div class="stat"><b>۱۴</b><span>مقطع و رشته تحصیلی</span></div>
          <div class="stat"><b>۳</b><span>رشته در متوسطه دوم</span></div>
        </div>

        <div class="ticker" aria-hidden="true">
          <div class="ticker__track">
            <div class="ticker__group">
              <span>پیش‌دبستانی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>دبستان <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>متوسطه اول <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>متوسطه دوم <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>ریاضی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>علوم تجربی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>علوم انسانی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>تربیت محور <i class="ticker__dot" aria-hidden="true"></i></span>
            </div>
            <div class="ticker__group">
              <span>پیش‌دبستانی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>دبستان <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>متوسطه اول <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>متوسطه دوم <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>ریاضی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>علوم تجربی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>علوم انسانی <i class="ticker__dot" aria-hidden="true"></i></span>
              <span>تربیت محور <i class="ticker__dot" aria-hidden="true"></i></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- about -->
    <section class="section" id="about">
      <div class="container about__grid">
        <div class="about__copy reveal">
          <span class="kicker"><span class="hash">#</span> درباره مجتمع</span>
          <h2 class="h2">مسیر <span class="accent">حیات طیبه</span> از اینجا شروع می‌شود.</h2>
          <p class="lead">
            از سال ۱۳۸۶، در چهار شعبه پسرانه و دخترانه در شیراز، تلاش کرده‌ایم مدرسه فقط محل درس خواندن نباشد؛
            جایی برای رشد شخصیت، کشف استعداد و ساختن آینده باشد.
          </p>

          <div class="principles">
            <div class="principle">
              <span class="principle__num">۰۱</span>
              <div>
                <h3>تربیت پیش از آموزش</h3>
                <p>فضای تربیتی، نمازخانه و همراهی مربیان، در کنار برنامه درسی و علمی.</p>
              </div>
            </div>
            <div class="principle">
              <span class="principle__num">۰۲</span>
              <div>
                <h3>کادر متخصص و دلسوز</h3>
                <p>معلمان باتجربه و مشاوران تحصیلی که مسیر هر دانش‌آموز را جداگانه می‌بینند.</p>
              </div>
            </div>
            <div class="principle">
              <span class="principle__num">۰۳</span>
              <div>
                <h3>محیط امن و بانشاط</h3>
                <p>فضایی صمیمی با ورزش، هنر، اردو و کارگاه‌های مهارتی برای همه سنین.</p>
              </div>
            </div>
          </div>

          <div class="about__cta">
            <a class="btn btn--dark" href="#features">
              بیشتر درباره ما بدانید
              <svg class="ic"><use href="#i-arrow-left"/></svg>
            </a>
            <span class="about__note">
              <svg class="ic"><use href="#i-shield"/></svg>
              تربیت محور • چهار شعبه در شیراز
            </span>
          </div>
        </div>

        <div class="collage reveal" style="--d:120ms">
          <figure class="collage__main">
            <img src="assets/img/classroom.jpg" alt="گروهی از دانش‌آموزان در حال کار گروهی با ربات آموزشی" loading="lazy">
          </figure>
          <figure class="collage__sub">
            <img src="assets/img/preschool.jpg" alt="دانش‌آموز پیش‌دبستانی در حال نقاشی" loading="lazy">
          </figure>
          <div class="collage__seal" aria-hidden="true">
            <small>از سال</small>
            <b>۱۳۸۶</b>
          </div>
          <div class="collage__card">
            <span class="collage__card-icon"><svg class="ic"><use href="#i-users"/></svg></span>
            <span>
              <strong>۴ شعبه در شیراز</strong>
              <span>پسرانه و دخترانه</span>
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- levels -->
    <section class="section section--tight levels" id="levels">
      <div class="container">
        <div class="section-head reveal">
          <div class="section-head__text">
            <span class="kicker"><span class="hash">#</span> مقاطع تحصیلی</span>
            <h2 class="h2">از اولین روز مدرسه تا کنکور</h2>
            <p class="lead">
              در هر مقطع، برنامه و فضای مخصوص همان سن؛ با امکان انتخاب شعبه پسرانه یا دخترانه.
            </p>
          </div>
          <a class="btn btn--ghost" href="#register">
            همه مقاطع را ببینید
            <svg class="ic"><use href="#i-arrow-left"/></svg>
          </a>
        </div>

        <div class="levels__grid">
          <article class="level-card reveal">
            <div class="level-card__media">
              <img src="assets/img/preschool.jpg" alt="کلاس پیش‌دبستانی و نقاشی کودکان" loading="lazy">
              <span class="level-card__idx">۰۱</span>
            </div>
            <div class="level-card__body">
              <h3>پیش‌دبستانی</h3>
              <span class="level-card__age"><svg class="ic"><use href="#i-clock"/></svg> ۴ تا ۶ سال</span>
              <p>بازی، مهارت و آماده‌سازی برای دبستان در فضایی شاد و امن.</p>
              <div class="level-card__foot">
                <div class="tags"><span class="tag">پسرانه</span><span class="tag">دخترانه</span></div>
                <a class="arrow-circle" href="#register" aria-label="پیش‌ثبت‌نام پیش‌دبستانی"><svg class="ic"><use href="#i-arrow-left"/></svg></a>
              </div>
            </div>
          </article>

          <article class="level-card reveal" style="--d:70ms">
            <div class="level-card__media">
              <img src="assets/img/hero-girl.jpg" alt="دانش‌آموز دبستانی در راهروی مدرسه" loading="lazy">
              <span class="level-card__idx">۰۲</span>
            </div>
            <div class="level-card__body">
              <h3>دبستان</h3>
              <span class="level-card__age"><svg class="ic"><use href="#i-clock"/></svg> ۷ تا ۱۱ سال</span>
              <p>پایه‌های اول تا ششم؛ یادگیری با تجربه، کتاب و بازی.</p>
              <div class="level-card__foot">
                <div class="tags"><span class="tag">پسرانه</span><span class="tag">دخترانه</span></div>
                <a class="arrow-circle" href="#register" aria-label="پیش‌ثبت‌نام دبستان"><svg class="ic"><use href="#i-arrow-left"/></svg></a>
              </div>
            </div>
          </article>

          <article class="level-card reveal" style="--d:140ms">
            <div class="level-card__media">
              <img src="assets/img/hero-boy.jpg" alt="دانش‌آموز متوسطه اول در آزمایشگاه" loading="lazy">
              <span class="level-card__idx">۰۳</span>
            </div>
            <div class="level-card__body">
              <h3>متوسطه اول</h3>
              <span class="level-card__age"><svg class="ic"><use href="#i-clock"/></svg> ۱۲ تا ۱۴ سال</span>
              <p>هفتم تا نهم؛ کشف استعداد، هدایت تحصیلی و مهارت‌آموزی.</p>
              <div class="level-card__foot">
                <div class="tags"><span class="tag">پسرانه</span><span class="tag">دخترانه</span></div>
                <a class="arrow-circle" href="#register" aria-label="پیش‌ثبت‌نام متوسطه اول"><svg class="ic"><use href="#i-arrow-left"/></svg></a>
              </div>
            </div>
          </article>

          <article class="level-card level-card--dark reveal" style="--d:210ms">
            <div class="level-card__media">
              <img src="assets/img/highschool.jpg" alt="دانش‌آموزان متوسطه دوم در کتابخانه مدرسه" loading="lazy">
              <span class="level-card__idx">۰۴</span>
            </div>
            <div class="level-card__body">
              <h3>متوسطه دوم</h3>
              <span class="level-card__age"><svg class="ic"><use href="#i-clock"/></svg> ۱۵ تا ۱۸ سال</span>
              <p>ریاضی، علوم تجربی و علوم انسانی؛ مسیر روشن تا کنکور.</p>
              <div class="level-card__foot">
                <div class="tags"><span class="tag">پسرانه</span><span class="tag">دخترانه</span></div>
                <a class="arrow-circle" href="#register" aria-label="پیش‌ثبت‌نام متوسطه دوم"><svg class="ic"><use href="#i-arrow-left"/></svg></a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- why -->
    <section class="section" id="features">
      <div class="container">
        <div class="why__panel reveal">
          <div class="why__head">
            <div>
              <span class="kicker kicker--dark"><span class="hash">#</span> چرا رهپویان وصال</span>
              <h2 class="h2">چیزی فراتر از <span class="lime">کلاس درس</span></h2>
              <p class="lead">
                امکانات، افتخارات و همراهی‌ای که مسیر رشد را واقعی می‌کند؛
                از آزمایشگاه و استودیو رسانه تا مشاوره و اردوهای گروهی.
              </p>
            </div>
            <div class="why__badge" aria-hidden="true">
              <small>از سال</small>
              <b>۱۳۸۶</b>
            </div>
          </div>

          <div class="bento">
            <div class="bento__item bento__item--photo">
              <img src="assets/img/highschool.jpg" alt="دانش‌آموزان در کتابخانه و فضای مطالعه" loading="lazy">
              <div class="bento__photo-content">
                <span class="kicker kicker--dark"><span class="hash">#</span> یادگیری فعال</span>
                <h3>یادگیری، فقط پشت میز نیست.</h3>
                <p>آزمایشگاه، کارگاه رباتیک و استودیو رسانه، در اختیار دانش‌آموزان.</p>
              </div>
            </div>

            <div class="bento__item">
              <span class="bento__icon"><svg class="ic"><use href="#i-flask"/></svg></span>
              <div>
                <h3>آزمایشگاه و کارگاه</h3>
                <p>از میکروسکوپ تا رباتیک؛ یادگیری با تجربه‌های واقعی.</p>
              </div>
            </div>

            <div class="bento__item">
              <span class="bento__icon"><svg class="ic"><use href="#i-compass"/></svg></span>
              <div>
                <h3>مشاوره و همراهی</h3>
                <p>مسیر تحصیلی و تربیتی، متناسب با هر دانش‌آموز.</p>
              </div>
            </div>

            <div class="bento__item">
              <span class="bento__icon"><svg class="ic"><use href="#i-trophy"/></svg></span>
              <div>
                <h3>ورزش، هنر و اردو</h3>
                <p>استعدادهایی که بیرون از کلاس شکوفا می‌شوند.</p>
              </div>
            </div>

            <div class="bento__item bento__item--lime">
              <span class="bento__icon"><svg class="ic"><use href="#i-star"/></svg></span>
              <div>
                <h3>افتخارات دانش‌آموزان</h3>
                <div class="bento__chips" style="margin-top:8px">
                  <span>رباتیک جهانی هند</span>
                  <span>رتبه‌های برتر کنکور</span>
                  <span>کشتی و شطرنج استان</span>
                </div>
              </div>
            </div>
          </div>

          <div class="why__foot">
            <span class="why__foot-item"><svg class="ic"><use href="#i-star"/></svg> رتبه‌های برتر کنکور</span>
            <span class="why__foot-item"><svg class="ic"><use href="#i-trophy"/></svg> رباتیک جهانی — هند</span>
            <span class="why__foot-item"><svg class="ic"><use href="#i-trophy"/></svg> قهرمانی کشتی و شطرنج استان</span>
            <span class="why__foot-item"><svg class="ic"><use href="#i-video"/></svg> استودیو رسانه و نمازخانه</span>
          </div>
        </div>
      </div>
    </section>

    <!-- quote -->
    <section class="section section--tight" aria-label="نظر والدین">
      <div class="container">
        <div class="quote reveal">
          <div>
            <svg class="quote__mark ic" aria-hidden="true"><use href="#i-quote"/></svg>
            <blockquote>
              برای ما مهم‌تر از نمره، این بود که دخترمان با اعتمادبه‌نفس و آرامش به مدرسه بیاید.
              در رهپویان وصال <span>همین اتفاق افتاد.</span>
            </blockquote>
            <div class="quote__author">
              <span class="quote__avatar" aria-hidden="true">م</span>
              <span>
                <strong>خانم موسوی</strong>
                <small>مادر دانش‌آموز پایه هفتم</small>
              </span>
            </div>
          </div>
          <div class="quote__side">
            <div class="quote__stars" aria-label="امتیاز ۴٫۹ از ۵">
              <svg class="ic ic--fill"><use href="#i-star"/></svg>
              <svg class="ic ic--fill"><use href="#i-star"/></svg>
              <svg class="ic ic--fill"><use href="#i-star"/></svg>
              <svg class="ic ic--fill"><use href="#i-star"/></svg>
              <svg class="ic ic--fill"><use href="#i-star"/></svg>
            </div>
            <div class="quote__score">۴٫۹ <small>از ۵</small></div>
            <p>میانگین رضایت والدین در نظرسنجی سال تحصیلی گذشته؛ بر اساس همراهی، فضای تربیتی و کیفیت آموزش.</p>
            <a class="link-arrow" href="#news">نظرهای بیشتر <svg class="ic"><use href="#i-arrow-left"/></svg></a>
          </div>
        </div>
      </div>
    </section>

    <!-- news -->
    <section class="section" id="news">
      <div class="container">
        <div class="section-head reveal">
          <div class="section-head__text">
            <span class="kicker"><span class="hash">#</span> اخبار و رویدادها</span>
            <h2 class="h2">از مجتمع چه خبر؟</h2>
            <p class="lead">لحظه‌های کوچک و اتفاق‌های بزرگ مدرسه، از کلاس و آزمایشگاه تا اردو و مسابقه.</p>
          </div>
          <a class="btn btn--ghost" href="#news">
            همه اخبار
            <svg class="ic"><use href="#i-arrow-left"/></svg>
          </a>
        </div>

        <div class="news__grid">
          <article class="news-card reveal">
            <div class="news-card__media">
              <img src="assets/img/classroom.jpg" alt="کار گروهی دانش‌آموزان با ربات" loading="lazy">
              <span class="news-card__date">۱۲ آبان ۱۴۰۴</span>
            </div>
            <div class="news-card__body">
              <span class="news-card__cat">آموزشی</span>
              <h3>درخشش تیم رباتیک در مسابقات جهانی هند</h3>
              <p>تیم رباتیک مجتمع با کسب مقام چهارم جهان، افتخاری تازه برای دانش‌آموزان رقم زد.</p>
              <a class="news-card__more" href="#">
                خواندن خبر
                <svg class="ic"><use href="#i-arrow-left"/></svg>
              </a>
            </div>
          </article>

          <article class="news-card reveal" style="--d:80ms">
            <div class="news-card__media">
              <img src="assets/img/preschool.jpg" alt="جشن الفبا در پیش‌دبستانی" loading="lazy">
              <span class="news-card__date">۵ آبان ۱۴۰۴</span>
            </div>
            <div class="news-card__body">
              <span class="news-card__cat">پیش‌دبستانی</span>
              <h3>جشن الفبا؛ اولین قدم‌های بزرگ</h3>
              <p>روزی پر از لبخند برای کوچک‌ترین اعضای خانواده رهپویان وصال و والدین‌شان.</p>
              <a class="news-card__more" href="#">
                خواندن خبر
                <svg class="ic"><use href="#i-arrow-left"/></svg>
              </a>
            </div>
          </article>

          <article class="news-card reveal" style="--d:160ms">
            <div class="news-card__media">
              <img src="assets/img/highschool.jpg" alt="کارگاه انتخاب رشته برای دانش‌آموزان متوسطه دوم" loading="lazy">
              <span class="news-card__date">۲۸ مهر ۱۴۰۴</span>
            </div>
            <div class="news-card__body">
              <span class="news-card__cat">متوسطه دوم</span>
              <h3>کارگاه انتخاب رشته و مسیر کنکور</h3>
              <p>همراه با مشاوران تخصصی، دانش‌آموزان پایه دهم مسیر تحصیلی خود را انتخاب کردند.</p>
              <a class="news-card__more" href="#">
                خواندن خبر
                <svg class="ic"><use href="#i-arrow-left"/></svg>
              </a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- registration CTA -->
    <section class="section" id="register">
      <div class="container">
        <div class="cta__panel reveal">
          <div class="cta__content">
            <span class="kicker kicker--dark"><span class="hash">#</span> پیش‌ثبت‌نام ۱۴۰۵–۱۴۰۶</span>
            <h2 class="h2">جای فرزند شما <span class="lime">خالی است.</span></h2>
            <p class="lead">
              در هر چهار شعبه پسرانه و دخترانه پذیرش داریم. فرم را پر کنید؛
              مشاور ما برای انتخاب مقطع و بازدید از مدرسه با شما تماس می‌گیرد.
            </p>
            <ul class="cta__list">
              <li><svg class="ic"><use href="#i-check-circle"/></svg> مشاوره رایگان انتخاب مقطع</li>
              <li><svg class="ic"><use href="#i-check-circle"/></svg> امکان بازدید از فضای مدرسه</li>
              <li><svg class="ic"><use href="#i-check-circle"/></svg> پاسخ‌گویی در روزهای کاری، ۸ تا ۱۶</li>
            </ul>
          </div>

          <div class="form-card" id="formCard">
            <div class="form-card__head">
              <div>
                <h3>درخواست پیش‌ثبت‌نام</h3>
                <p>فرم کوتاه؛ کمتر از ۲ دقیقه</p>
              </div>
              <span class="form-card__badge"><svg class="ic"><use href="#i-clock"/></svg> ۲ دقیقه</span>
            </div>

            <form class="form-card__body" id="preRegisterForm">
              <div class="field">
                <label for="fullName">نام و نام خانوادگی</label>
                <input id="fullName" name="fullName" type="text" placeholder="مثلاً مریم احمدی" autocomplete="name" required>
              </div>
              <div class="field">
                <label for="phone">شماره تماس</label>
                <input id="phone" name="phone" type="tel" inputmode="tel" placeholder="۰۹۱۲ ۰۰۰ ۰۰۰۰" autocomplete="tel" required>
              </div>
              <div class="field">
                <label for="level">مقطع مورد نظر</label>
                <select id="level" name="level" required>
                  <option value="" selected disabled>انتخاب مقطع</option>
                  <option>پیش‌دبستانی</option>
                  <option>دبستان</option>
                  <option>متوسطه اول</option>
                  <option>متوسطه دوم — ریاضی</option>
                  <option>متوسطه دوم — تجربی</option>
                  <option>متوسطه دوم — انسانی</option>
                </select>
              </div>
              <button class="btn btn--dark btn--block" type="submit">
                <span class="dot" aria-hidden="true"></span>
                ارسال درخواست
              </button>
              <p class="form-note">
                <svg class="ic"><use href="#i-shield"/></svg>
                اطلاعات شما محرمانه است و فقط برای تماس مشاوره استفاده می‌شود.
              </p>
            </form>

            <div class="form-success" role="status">
              <svg class="ic"><use href="#i-check-circle"/></svg>
              <div>
                <strong>درخواست شما ثبت شد.</strong>
                <p>مشاور مجتمع در اولین فرصت با شما تماس می‌گیرد. ممنون از اعتمادتان.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- principal contact -->
    <section class="section section--tight principal" id="principal" aria-labelledby="principalTitle">
      <div class="container">
        <div class="principal__panel reveal">
          <div class="principal__intro">
            <div class="principal__head">
              <div class="principal__avatar" ><img src="assets/img/Untitled.png"   alt="حاج آقا سید محمد انجوی‌نژاد"></div>
              <div>
                <span class="kicker"><span class="hash">#</span> دفتر مدیریت</span>
                <h2 class="principal__title" id="principalTitle">ارتباط با حاج آقا انجوی نژاد</h2>
              </div>
            </div>
            <p class="principal__text">
              برای هماهنگی دیدار، طرح پیشنهاد و انتقاد یا پیگیری موضوعات آموزشی و تربیتی،
              می‌توانید از طریق دفتر مدیریت پیام خود را ثبت کنید؛ در اولین فرصت پاسخ داده می‌شود.
            </p>

            <ul class="principal__meta">
              <li><svg class="ic"><use href="#i-clock"/></svg> پاسخ‌گویی در روزهای کاری، ۸ تا ۱۶</li>
              <li><svg class="ic"><use href="#i-calendar"/></svg> دیدار حضوری با تعیین وقت قبلی</li>
              <li><svg class="ic"><use href="#i-shield"/></svg> پیام‌ها محرمانه ثبت می‌شوند</li>
            </ul>

            <div class="principal__channels">
              <a class="principal__channel" href="tel:+987132363307">
                <span class="principal__channel-icon"><svg class="ic"><use href="#i-phone"/></svg></span>
                <span>
                  <small>تلفن دفتر مدیریت</small>
                  <strong dir="ltr">۰۷۱-۳۲۳۶۳۳۰۷</strong>
                </span>
              </a>
              <a class="principal__channel" href="tel:+989172891139">
                <span class="principal__channel-icon principal__channel-icon--coral"><svg class="ic"><use href="#i-message"/></svg></span>
                <span>
                  <small>پیام و هماهنگی دیدار</small>
                  <strong dir="ltr">۰۹۱۷۲۸۹۱۱۳۹</strong>
                </span>
              </a>
            </div>
          </div>

          <div class="principal__form">
            <div class="principal__form-head">
              <h3>ارسال پیام به دفتر مدیریت</h3>
              <p>فرم کوتاه؛ پاسخ‌گویی توسط دفتر حاج آقا انجوی نژاد انجام می‌شود.</p>
            </div>

            <form id="principalForm" novalidate>
              <div class="principal__row">
                <div class="field">
                  <label for="pName">نام و نام خانوادگی</label>
                  <input id="pName" name="pName" type="text" placeholder="مثلاً مریم احمدی" autocomplete="name" required>
                </div>
                <div class="field">
                  <label for="pPhone">شماره تماس</label>
                  <input id="pPhone" name="pPhone" type="tel" inputmode="tel" placeholder="۰۹۱۲ ۰۰۰ ۰۰۰۰" autocomplete="tel" required>
                </div>
              </div>
              <div class="field">
                <label for="pSubject">موضوع پیام</label>
                <select id="pSubject" name="pSubject" required>
                  <option value="" selected disabled>انتخاب موضوع</option>
                  <option>درخواست دیدار</option>
                  <option>پیشنهاد و انتقاد</option>
                  <option>موضوع آموزشی و تربیتی</option>
                  <option>امور مالی و شهریه</option>
                  <option>سایر موضوعات</option>
                </select>
              </div>
              <div class="field">
                <label for="pMessage">متن پیام</label>
                <textarea id="pMessage" name="pMessage" rows="4" placeholder="موضوع را کوتاه و روشن بنویسید…" required></textarea>
              </div>
              <button class="btn btn--dark btn--block" type="submit">
                <span class="dot" aria-hidden="true"></span>
                ارسال پیام
              </button>
              <p class="form-note">
                <svg class="ic"><use href="#i-shield"/></svg>
                اطلاعات شما فقط در اختیار دفتر مدیریت قرار می‌گیرد.
              </p>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>



  <div class="toast" id="toast" role="status" aria-live="polite">
    <svg class="ic"><use href="#i-check-circle"/></svg>
    <span id="toastText"></span>
  </div>

  <script src="assets/js/main.js"></script>

  <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
