<?php
declare(strict_types=1);
?>

</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer__top">
            <div class="footer__about">
                <a
                    class="brand brand--dark"
                    href="<?= e(site_url('index.php')); ?>"
                    aria-label="<?= e(SITE_NAME); ?>"
                >
                    <img
                        class="brand__mark"
                        src="<?= e(asset_url('img/logo-pvesal.png')); ?>"
                        alt=""
                        width="48"
                        height="48"
                        loading="lazy"
                    >

                    <span class="brand__text">
                        <small>مجتمع آموزشی</small>
                        <strong>شهدای رهپویان وصال</strong>
                    </span>
                </a>

                <p>
                    محیطی تربیت‌محور برای رشد علمی، شخصیتی و اجتماعی
                    دانش‌آموزان از پیش‌دبستانی تا متوسطه دوم.
                </p>

                <div class="footer__socials">
                    <a
                        class="icon-btn icon-btn--glass"
                        href="#"
                        aria-label="صفحه اینستاگرام مجتمع"
                    >
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-instagram"></use>
                        </svg>
                    </a>

                    <a
                        class="icon-btn icon-btn--glass"
                        href="tel:+98<?= e(ltrim(MAIN_PHONE, '0')); ?>"
                        aria-label="تماس تلفنی با مجتمع"
                    >
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-phone"></use>
                        </svg>
                    </a>

                    <a
                        class="icon-btn icon-btn--glass"
                        href="<?= e(site_url('contact.php')); ?>"
                        aria-label="نشانی شعب مجتمع"
                    >
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-location"></use>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="footer__column">
                <h2>دسترسی سریع</h2>

                <ul>
                    <li>
                        <a href="<?= e(site_url('about.php')); ?>">درباره مجتمع</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('facilities.php')); ?>">امکانات آموزشی</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('news.php')); ?>">اخبار و رویدادها</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('register.php')); ?>">پیش‌ثبت‌نام</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('contact.php')); ?>">تماس با ما</a>
                    </li>
                </ul>
            </div>

            <div class="footer__column">
                <h2>مقاطع تحصیلی</h2>

                <ul>
                    <li>
                        <a href="<?= e(site_url('preschool.php')); ?>">پیش‌دبستانی</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('elementary.php')); ?>">دبستان</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('middle-school.php')); ?>">متوسطه اول</a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('high-school.php')); ?>">متوسطه دوم</a>
                    </li>
                </ul>
            </div>

            <div class="footer__column footer__contact">
                <h2>ارتباط با مجتمع</h2>

                <ul>
                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-location"></use>
                        </svg>

                        <span>
                            شیراز، خیابان ملاصدرا، خیابان هدایت غربی،
                            پلاک ۲۰۷
                        </span>
                    </li>

                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-phone"></use>
                        </svg>

                        <a href="tel:+98<?= e(ltrim(MAIN_PHONE, '0')); ?>">
                            <?= e(MAIN_PHONE_DISPLAY); ?>
                        </a>
                    </li>

                    <li>
                        <svg class="ic" aria-hidden="true">
                            <use href="#i-clock"></use>
                        </svg>

                        <span><?= e(WORKING_HOURS); ?></span>
                    </li>
                </ul>

                <a class="footer__map-link" href="<?= e(site_url('contact.php')); ?>">
                    مشاهده همه شعب
                    <svg class="ic" aria-hidden="true">
                        <use href="#i-arrow-left"></use>
                    </svg>
                </a>
            </div>
        </div>

        <div class="footer__bottom">
            <p>
                © <?= e((string) date('Y')); ?>
                <?= e(SITE_NAME); ?>؛ تمامی حقوق محفوظ است.
            </p>

            <p>
                طراحی و توسعه با رعایت دسترس‌پذیری، امنیت و ساختار واکنش‌گرا
            </p>
        </div>

        <div class="footer__watermark" aria-hidden="true">
            رهپویان وصال
        </div>
    </div>
</footer>

<div class="toast" id="toast" role="status" aria-live="polite">
    <svg class="ic" aria-hidden="true">
        <use href="#i-check-circle"></use>
    </svg>

    <span id="toastText"></span>
</div>

<script src="<?= e(asset_url('js/main.js')); ?>"></script>


</body>
</html>