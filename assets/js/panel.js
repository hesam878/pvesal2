(function () {
  'use strict';

  var body = document.body;
  var sidebarOpen = document.getElementById('sidebarOpen');
  var sidebarClose = document.getElementById('sidebarClose');
  var overlay = document.getElementById('overlay');
  var notifBtn = document.getElementById('notifBtn');
  var notifPop = document.getElementById('notifPop');
  var toast = document.getElementById('toast');
  var toastText = document.getElementById('toastText');
  var toastTimer;

  /* ---------- drawer ---------- */
  function openDrawer() {
    body.classList.add('drawer-open');
    if (sidebarOpen) sidebarOpen.setAttribute('aria-expanded', 'true');
    if (overlay) overlay.setAttribute('aria-hidden', 'false');
    if (sidebarClose) sidebarClose.focus();
  }

  function closeDrawer(returnFocus) {
    body.classList.remove('drawer-open');
    if (sidebarOpen) sidebarOpen.setAttribute('aria-expanded', 'false');
    if (overlay) overlay.setAttribute('aria-hidden', 'true');
    if (returnFocus && sidebarOpen) sidebarOpen.focus();
  }

  if (sidebarOpen) sidebarOpen.addEventListener('click', openDrawer);
  if (sidebarClose) sidebarClose.addEventListener('click', function () { closeDrawer(true); });
  if (overlay) overlay.addEventListener('click', function () { closeDrawer(false); });

  document.querySelectorAll('.side-link').forEach(function (link) {
    link.addEventListener('click', function () {
      if (window.innerWidth <= 1024) closeDrawer(false);
    });
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 1024 && body.classList.contains('drawer-open')) closeDrawer(false);
  });

  /* ---------- toast ---------- */
  function showToast(message) {
    if (!toast) return;
    toastText.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.classList.remove('is-visible');
    }, 4000);
  }

  /* ---------- notifications ---------- */
  function closeNotif() {
    if (!notifPop || !notifBtn) return;
    notifPop.classList.remove('is-open');
    notifPop.setAttribute('aria-hidden', 'true');
    notifBtn.setAttribute('aria-expanded', 'false');
  }

  if (notifBtn && notifPop) {
    notifBtn.addEventListener('click', function (event) {
      event.stopPropagation();
      var isOpen = notifPop.classList.toggle('is-open');
      notifPop.setAttribute('aria-hidden', String(!isOpen));
      notifBtn.setAttribute('aria-expanded', String(isOpen));
    });

    notifPop.addEventListener('click', function (event) {
      if (event.target.closest('a')) closeNotif();
    });

    document.addEventListener('click', function (event) {
      if (!notifPop.contains(event.target) && !notifBtn.contains(event.target)) closeNotif();
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (notifPop && notifPop.classList.contains('is-open')) {
      closeNotif();
      notifBtn.focus();
    }
    if (body.classList.contains('drawer-open')) closeDrawer(true);
  });

  /* ---------- child switcher ---------- */
  var children = {
    sara: {
      label: 'سارا رضایی — پایه هفتم',
      average: '۱۸٫۷۵',
      attendance: '۹۸٪',
      homework: '۱۲ <small>/ ۱۴</small>',
      tuition: '۷۵٪',
      chart: 'روند معدل سارا',
      growth: 'نقشه رشد سارا'
    },
    amir: {
      label: 'امیرعلی رضایی — پایه چهارم',
      average: '۱۹٫۲۰',
      attendance: '۱۰۰٪',
      homework: '۱۴ <small>/ ۱۴</small>',
      tuition: '۵۰٪',
      chart: 'روند معدل امیرعلی',
      growth: 'نقشه رشد امیرعلی'
    }
  };

  var childButtons = document.querySelectorAll('.child');
  var childLabel = document.getElementById('childLabel');
  var statAverage = document.getElementById('statAverage');
  var statAttendance = document.getElementById('statAttendance');
  var statHomework = document.getElementById('statHomework');
  var statTuition = document.getElementById('statTuition');
  var chartTitle = document.getElementById('chartTitle');
  var growthTitle = document.getElementById('growthTitle');

  childButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var data = children[button.dataset.child];
      if (!data) return;

      childButtons.forEach(function (item) {
        var active = item === button;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', String(active));
      });

      if (childLabel) childLabel.textContent = data.label;
      if (statAverage) statAverage.textContent = data.average;
      if (statAttendance) statAttendance.textContent = data.attendance;
      if (statHomework) statHomework.innerHTML = data.homework;
      if (statTuition) statTuition.textContent = data.tuition;
      if (chartTitle) chartTitle.textContent = data.chart;
      if (growthTitle) growthTitle.textContent = data.growth;
    });
  });

  /* ---------- tabs ---------- */
  var tabs = document.querySelectorAll('.tab[data-tab]');
  var panels = {
    messages: document.getElementById('tab-messages'),
    notices: document.getElementById('tab-notices')
  };

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      tabs.forEach(function (item) {
        var active = item === tab;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-selected', String(active));
      });

      Object.keys(panels).forEach(function (key) {
        if (!panels[key]) return;
        var active = key === tab.dataset.tab;
        panels[key].classList.toggle('is-active', active);
        panels[key].setAttribute('aria-hidden', String(!active));
      });
    });
  });

  /* ---------- demo actions ---------- */
  document.querySelectorAll('[data-toast]').forEach(function (button) {
    button.addEventListener('click', function () {
      showToast(button.getAttribute('data-toast'));
    });
  });

  var payBtn = document.getElementById('payBtn');
  if (payBtn) {
    payBtn.addEventListener('click', function () {
      showToast('در نسخه نهایی، کاربر به درگاه پرداخت امن منتقل می‌شود.');
    });
  }
})();
