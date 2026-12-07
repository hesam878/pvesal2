(function () {
  'use strict';

  var body = document.body;
  var header = document.getElementById('siteHeader');
  var menu = document.getElementById('mobileMenu');
  var menuOpen = document.getElementById('menuOpen');
  var menuClose = document.getElementById('menuClose');
  var toast = document.getElementById('toast');
  var toastText = document.getElementById('toastText');
  var toastTimer;
  var lastFocusedElement = null;

  /* -------------------------------------------------------
     Helpers
  ------------------------------------------------------- */

  function showToast(message) {
    if (!toast || !toastText) {
      return;
    }

    toastText.textContent = message;
    toast.classList.add('is-visible');

    window.clearTimeout(toastTimer);

    toastTimer = window.setTimeout(function () {
      toast.classList.remove('is-visible');
    }, 4200);
  }

  function getFocusableElements(container) {
    if (!container) {
      return [];
    }

    return Array.prototype.slice.call(
      container.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), ' +
        'select:not([disabled]), textarea:not([disabled]), ' +
        '[tabindex]:not([tabindex="-1"])'
      )
    ).filter(function (element) {
      return element.offsetParent !== null;
    });
  }

  function normalizeDigits(value) {
    var persianDigits = '۰۱۲۳۴۵۶۷۸۹';
    var arabicDigits = '٠١٢٣٤٥٦٧٨٩';

    return String(value || '')
      .replace(/[۰-۹]/g, function (digit) {
        return String(persianDigits.indexOf(digit));
      })
      .replace(/[٠-٩]/g, function (digit) {
        return String(arabicDigits.indexOf(digit));
      });
  }

  function isValidPhone(value) {
    var normalized = normalizeDigits(value).replace(/[^\d+]/g, '');

    return /^(?:\+98|0098|0)?(?:9\d{9}|7\d{7,9})$/.test(normalized);
  }

  /* -------------------------------------------------------
     Header
  ------------------------------------------------------- */

  function updateHeader() {
    if (!header) {
      return;
    }

    header.classList.toggle('is-scrolled', window.scrollY > 8);
  }

  updateHeader();

  window.addEventListener('scroll', updateHeader, {
    passive: true
  });

  /* -------------------------------------------------------
     Mobile menu
  ------------------------------------------------------- */

  function openMenu() {
    if (!menu || !menuOpen) {
      return;
    }

    lastFocusedElement = document.activeElement;

    body.classList.add('menu-open');
    menu.setAttribute('aria-hidden', 'false');
    menuOpen.setAttribute('aria-expanded', 'true');

    if (menuClose) {
      menuClose.focus();
    }
  }

  function closeMenu(returnFocus) {
    if (!menu || !menuOpen) {
      return;
    }

    body.classList.remove('menu-open');
    menu.setAttribute('aria-hidden', 'true');
    menuOpen.setAttribute('aria-expanded', 'false');

    if (returnFocus) {
      if (
        lastFocusedElement &&
        typeof lastFocusedElement.focus === 'function'
      ) {
        lastFocusedElement.focus();
      } else {
        menuOpen.focus();
      }
    }
  }

  if (menuOpen) {
    menuOpen.addEventListener('click', openMenu);
  }

  if (menuClose) {
    menuClose.addEventListener('click', function () {
      closeMenu(true);
    });
  }

  if (menu) {
    menu.addEventListener('click', function (event) {
      var link = event.target.closest('a');

      if (link) {
        closeMenu(false);
      }
    });

    menu.addEventListener('keydown', function (event) {
      if (event.key !== 'Tab' || !body.classList.contains('menu-open')) {
        return;
      }

      var focusableElements = getFocusableElements(menu);

      if (!focusableElements.length) {
        return;
      }

      var firstElement = focusableElements[0];
      var lastElement = focusableElements[focusableElements.length - 1];

      if (event.shiftKey && document.activeElement === firstElement) {
        event.preventDefault();
        lastElement.focus();
      } else if (!event.shiftKey && document.activeElement === lastElement) {
        event.preventDefault();
        firstElement.focus();
      }
    });
  }

  document.addEventListener('keydown', function (event) {
    if (
      event.key === 'Escape' &&
      body.classList.contains('menu-open')
    ) {
      closeMenu(true);
    }
  });

  window.addEventListener('resize', function () {
    if (
      window.innerWidth > 1080 &&
      body.classList.contains('menu-open')
    ) {
      closeMenu(false);
    }
  });

  /* -------------------------------------------------------
     Mobile submenus
  ------------------------------------------------------- */

  document.querySelectorAll('[data-submenu]').forEach(function (button) {
    button.addEventListener('click', function () {
      var selector = button.getAttribute('data-submenu');
      var target = selector ? document.querySelector(selector) : null;

      if (!target) {
        return;
      }

      var isOpen = target.classList.toggle('is-open');

      button.setAttribute('aria-expanded', String(isOpen));

      var icon = button.querySelector('svg');

      if (icon) {
        icon.style.transform = isOpen ? 'rotate(180deg)' : '';
      }
    });
  });

  /* -------------------------------------------------------
     Desktop dropdown keyboard support
  ------------------------------------------------------- */

  document.querySelectorAll('.nav__item.has-menu').forEach(function (item) {
    var trigger = item.querySelector('.nav__link');
    var dropdown = item.querySelector('.dropdown');

    if (!trigger || !dropdown) {
      return;
    }

    trigger.addEventListener('keydown', function (event) {
      if (event.key !== 'ArrowDown') {
        return;
      }

      var firstLink = dropdown.querySelector('a');

      if (!firstLink) {
        return;
      }

      event.preventDefault();
      item.classList.add('is-open');
      firstLink.focus();
    });

    item.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        item.classList.remove('is-open');
        trigger.focus();
      }
    });

    item.addEventListener('focusout', function (event) {
      if (!item.contains(event.relatedTarget)) {
        item.classList.remove('is-open');
      }
    });
  });

  /* -------------------------------------------------------
     Reveal animation
  ------------------------------------------------------- */

  var revealItems = document.querySelectorAll('.reveal');

  if (
    'IntersectionObserver' in window &&
    revealItems.length &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches
  ) {
    var revealObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.1,
        rootMargin: '0px 0px -35px 0px'
      }
    );

    revealItems.forEach(function (item) {
      revealObserver.observe(item);
    });
  } else {
    revealItems.forEach(function (item) {
      item.classList.add('is-visible');
    });
  }

  /* -------------------------------------------------------
     Smooth anchor scrolling
  ------------------------------------------------------- */

  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      var href = link.getAttribute('href');

      if (!href || href === '#') {
        return;
      }

      var target;

      try {
        target = document.querySelector(href);
      } catch (error) {
        return;
      }

      if (!target) {
        return;
      }

      event.preventDefault();

      target.scrollIntoView({
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches
          ? 'auto'
          : 'smooth',
        block: 'start'
      });

      if (!target.hasAttribute('tabindex')) {
        target.setAttribute('tabindex', '-1');
      }

      window.setTimeout(function () {
        target.focus({
          preventScroll: true
        });
      }, 500);
    });
  });

  /* -------------------------------------------------------
     News category filter
  ------------------------------------------------------- */

  var newsFilter = document.querySelector('[data-news-filter]');
  var newsGrid = document.querySelector('[data-news-grid]');
  var newsEmpty = document.querySelector('[data-news-empty]');

  if (newsFilter && newsGrid) {
    var filterButtons = newsFilter.querySelectorAll('[data-category]');
    var newsCards = newsGrid.querySelectorAll('[data-news-item]');

    filterButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var selectedCategory =
          button.getAttribute('data-category') || 'همه';

        var visibleCount = 0;

        filterButtons.forEach(function (currentButton) {
          var isCurrent = currentButton === button;

          currentButton.classList.toggle('is-active', isCurrent);
          currentButton.setAttribute(
            'aria-pressed',
            isCurrent ? 'true' : 'false'
          );
        });

        newsCards.forEach(function (card) {
          var cardCategory = card.getAttribute('data-category') || '';
          var shouldShow =
            selectedCategory === 'همه' ||
            cardCategory === selectedCategory;

          card.hidden = !shouldShow;

          if (shouldShow) {
            visibleCount += 1;
          }
        });

        if (newsEmpty) {
          newsEmpty.classList.toggle('is-visible', visibleCount === 0);
        }
      });
    });
  }

  /* -------------------------------------------------------
     Copy current URL
  ------------------------------------------------------- */

  document.querySelectorAll('[data-copy-url]').forEach(function (button) {
    button.addEventListener('click', function () {
      var currentUrl = window.location.href;

      if (
        navigator.clipboard &&
        typeof navigator.clipboard.writeText === 'function'
      ) {
        navigator.clipboard.writeText(currentUrl)
          .then(function () {
            showToast('پیوند خبر کپی شد.');
          })
          .catch(function () {
            fallbackCopy(currentUrl);
          });

        return;
      }

      fallbackCopy(currentUrl);
    });
  });

  function fallbackCopy(text) {
    var textarea = document.createElement('textarea');

    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';

    document.body.appendChild(textarea);

    textarea.select();
    textarea.setSelectionRange(0, textarea.value.length);

    try {
      document.execCommand('copy');
      showToast('پیوند خبر کپی شد.');
    } catch (error) {
      showToast('کپی پیوند انجام نشد.');
    }

    document.body.removeChild(textarea);
  }

  /* -------------------------------------------------------
     Pre-registration form
  ------------------------------------------------------- */

  var registrationForm = document.getElementById('preRegisterForm');
  var formCard = document.getElementById('formCard');
  var registrationPhone = document.getElementById('phone');

  if (registrationPhone) {
    registrationPhone.addEventListener('input', function () {
      registrationPhone.setCustomValidity('');
    });
  }

  if (registrationForm) {
    registrationForm.addEventListener('submit', function (event) {
      event.preventDefault();

      if (!registrationForm.reportValidity()) {
        return;
      }

      if (
        registrationPhone &&
        !isValidPhone(registrationPhone.value)
      ) {
        registrationPhone.setCustomValidity(
          'لطفاً شماره تماس معتبر وارد کنید.'
        );
        registrationPhone.reportValidity();
        return;
      }

      if (registrationPhone) {
        registrationPhone.setCustomValidity('');
      }

      if (formCard) {
        formCard.classList.add('is-sent');

        formCard.scrollIntoView({
          behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ? 'auto'
            : 'smooth',
          block: 'center'
        });
      }

      showToast('درخواست پیش‌ثبت‌نام با موفقیت ثبت شد.');
    });
  }

  /* -------------------------------------------------------
     Principal contact form
  ------------------------------------------------------- */

  var principalForm = document.getElementById('principalForm');
  var principalPhone = document.getElementById('pPhone');

  if (principalPhone) {
    principalPhone.addEventListener('input', function () {
      principalPhone.setCustomValidity('');
    });
  }

  if (principalForm) {
    principalForm.addEventListener('submit', function (event) {
      event.preventDefault();

      if (!principalForm.reportValidity()) {
        return;
      }

      if (
        principalPhone &&
        !isValidPhone(principalPhone.value)
      ) {
        principalPhone.setCustomValidity(
          'لطفاً شماره تماس معتبر وارد کنید.'
        );
        principalPhone.reportValidity();
        return;
      }

      if (principalPhone) {
        principalPhone.setCustomValidity('');
      }

      principalForm.reset();
      showToast('پیام شما برای دفتر مدیریت ثبت شد.');
    });
  }

  /* -------------------------------------------------------
     Generic forms
  ------------------------------------------------------- */

  document.querySelectorAll('[data-ajax-form]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();

      if (!form.reportValidity()) {
        return;
      }

      var phoneInput = form.querySelector(
        'input[type="tel"], input[data-phone]'
      );

      if (phoneInput && !isValidPhone(phoneInput.value)) {
        phoneInput.setCustomValidity(
          'لطفاً شماره تماس معتبر وارد کنید.'
        );
        phoneInput.reportValidity();
        return;
      }

      if (phoneInput) {
        phoneInput.setCustomValidity('');
      }

      var successMessage =
        form.getAttribute('data-success-message') ||
        'اطلاعات شما با موفقیت ثبت شد.';

      form.reset();
      showToast(successMessage);
    });
  });

  /* -------------------------------------------------------
     Auto-select registration level from URL
  ------------------------------------------------------- */

  var levelSelect = document.getElementById('level');

  if (levelSelect && 'URLSearchParams' in window) {
    var params = new URLSearchParams(window.location.search);
    var selectedLevel = params.get('level');

    if (selectedLevel) {
      Array.prototype.forEach.call(levelSelect.options, function (option) {
        if (
          option.value === selectedLevel ||
          option.textContent.trim() === selectedLevel
        ) {
          levelSelect.value = option.value;
        }
      });
    }
  }
})();