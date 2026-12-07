(function () {
  'use strict';

  var body = document.body;
  var pageTitle = document.getElementById('pageTitle');
  var toast = document.getElementById('toast');
  var toastText = document.getElementById('toastText');
  var toastTimer;

  var VIEW_TITLES = {
    dashboard: 'داشبورد مدیریت',
    applications: 'پیش‌ثبت‌نام‌ها',
    students: 'دانش‌آموزان',
    classes: 'کلاس‌ها و برنامه',
    staff: 'کارکنان',
    attendance: 'حضور و غیاب',
    finance: 'مالی و شهریه',
    content: 'محتوای سایت',
    news: 'اخبار و اطلاعیه‌ها',
    messages: 'پیام‌ها',
    reports: 'گزارش‌ها',
    settings: 'تنظیمات'
  };

  function esc(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function showToast(message) {
    if (!toast) return;
    toastText.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.classList.remove('is-visible');
    }, 3800);
  }

  /* =====================================================
     sidebar drawer
     ===================================================== */
  var sidebarOpen = document.getElementById('sidebarOpen');
  var sidebarClose = document.getElementById('sidebarClose');
  var overlay = document.getElementById('overlay');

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

  window.addEventListener('resize', function () {
    if (window.innerWidth > 1024 && body.classList.contains('drawer-open')) closeDrawer(false);
  });

  /* =====================================================
     notifications
     ===================================================== */
  var notifBtn = document.getElementById('notifBtn');
  var notifPop = document.getElementById('notifPop');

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
      event.stopPropagation();
      if (event.target.closest('[data-view]')) closeNotif();
    });

    document.addEventListener('click', function () {
      if (notifPop.classList.contains('is-open')) closeNotif();
    });
  }

  /* =====================================================
     view switching
     ===================================================== */
  var views = document.querySelectorAll('.admin-view');
  var sideLinks = document.querySelectorAll('.side-link');
  var currentView = 'dashboard';

  function setView(name, skipScroll) {
    var target = document.getElementById('view-' + name);
    if (!target) return;

    currentView = name;
    views.forEach(function (view) {
      view.classList.toggle('is-active', view === target);
    });
    sideLinks.forEach(function (link) {
      link.classList.toggle('is-active', link.dataset.view === name);
    });
    if (pageTitle && VIEW_TITLES[name]) pageTitle.textContent = VIEW_TITLES[name];

    closeNotif();
    if (window.innerWidth <= 1024) closeDrawer(false);
    if (!skipScroll) window.scrollTo({ top: 0, behavior: 'smooth' });

    if (history.replaceState) history.replaceState(null, '', '#' + name);
    applyViewFilters(name);
  }

  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-view]');
    if (!trigger) return;
    event.preventDefault();
    setView(trigger.dataset.view);
  });

  /* =====================================================
     table filters
     ===================================================== */
  var globalSearch = document.getElementById('globalSearch');
  var globalTerm = '';

  function visibleRows(table) {
    if (!table || !table.tBodies.length) return [];
    return Array.prototype.filter.call(table.tBodies[0].rows, function (row) {
      return !row.classList.contains('no-results');
    });
  }

  function toggleEmptyState(table, shown) {
    var bodyEl = table.tBodies[0];
    var empty = bodyEl.querySelector('.no-results');
    if (shown > 0) {
      if (empty) empty.remove();
      return;
    }
    if (!empty) {
      empty = document.createElement('tr');
      empty.className = 'no-results';
      empty.innerHTML = '<td colspan="' + table.tHead.rows[0].cells.length + '">موردی با این فیلترها پیدا نشد.</td>';
      bodyEl.appendChild(empty);
    }
  }

  function applyViewFilters(name) {
    var view = document.getElementById('view-' + name);
    if (!view) return;
    var table = view.querySelector('table[data-table]');
    if (!table) return;

    var activeSeg = view.querySelector('[data-filter-group] .seg.is-active');
    var status = activeSeg ? activeSeg.dataset.statusFilter : 'all';
    var levelSelect = view.querySelector('[data-select-filter="level"]');
    var branchSelect = view.querySelector('[data-select-filter="branch"]');
    var level = levelSelect ? levelSelect.value : 'all';
    var branch = branchSelect ? branchSelect.value : 'all';
    var localSearch = view.querySelector('[data-search]');
    var term = ((localSearch && localSearch.value) || '').trim();
    term = (term + ' ' + globalTerm).trim().toLowerCase();

    var shown = 0;
    visibleRows(table).forEach(function (row) {
      var ok = true;
      if (status !== 'all' && row.dataset.status !== status) ok = false;
      if (level !== 'all' && row.dataset.level !== level) ok = false;
      if (branch !== 'all' && row.dataset.branch !== branch) ok = false;
      if (term && row.textContent.toLowerCase().indexOf(term) === -1) ok = false;
      row.hidden = !ok;
      if (ok) shown += 1;
    });

    toggleEmptyState(table, shown);
  }

  document.querySelectorAll('[data-filter-group]').forEach(function (group) {
    group.addEventListener('click', function (event) {
      var seg = event.target.closest('.seg');
      if (!seg) return;
      group.querySelectorAll('.seg').forEach(function (item) {
        item.classList.toggle('is-active', item === seg);
      });
      applyViewFilters(currentView);
    });
  });

  document.querySelectorAll('[data-select-filter]').forEach(function (select) {
    select.addEventListener('change', function () { applyViewFilters(currentView); });
  });

  document.querySelectorAll('[data-search]').forEach(function (input) {
    input.addEventListener('input', function () { applyViewFilters(currentView); });
  });

  if (globalSearch) {
    globalSearch.addEventListener('input', function () {
      globalTerm = globalSearch.value.trim().toLowerCase();
      applyViewFilters(currentView);
    });
  }

  /* =====================================================
     modal
     ===================================================== */
  var modal = document.getElementById('modal');
  var modalTitle = document.getElementById('modalTitle');
  var modalBody = document.getElementById('modalBody');

  function openModal(title, html) {
    if (!modal) return;
    modalTitle.textContent = title;
    modalBody.innerHTML = html;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    var first = modalBody.querySelector('input, select, textarea');
    if (first) setTimeout(function () { first.focus(); }, 80);
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
  }

  document.addEventListener('click', function (event) {
    if (event.target.closest('[data-close-modal]')) closeModal();
  });

  function submitButtons(label) {
    return '<div class="modal__foot">' +
      '<button class="btn btn--ghost btn--sm" type="button" data-close-modal>انصراف</button>' +
      '<button class="btn btn--dark btn--sm" type="submit"><span class="dot" aria-hidden="true"></span>' + label + '</button>' +
      '</div>';
  }

  function field(label, control) {
    return '<div class="field"><label>' + label + '</label>' + control + '</div>';
  }

  function input(name, options) {
    options = options || {};
    return '<input name="' + name + '" type="' + (options.type || 'text') + '"' +
      (options.dir ? ' dir="' + options.dir + '"' : '') +
      (options.placeholder ? ' placeholder="' + esc(options.placeholder) + '"' : '') +
      (options.value ? ' value="' + esc(options.value) + '"' : '') +
      (options.required ? ' required' : '') + '>';
  }

  function select(name, options, selected) {
    return '<select name="' + name + '">' + options.map(function (option) {
      var value = typeof option === 'string' ? option : option.value;
      var text = typeof option === 'string' ? option : option.text;
      return '<option value="' + esc(value) + '"' + (value === selected ? ' selected' : '') + '>' + esc(text) + '</option>';
    }).join('') + '</select>';
  }

  function textarea(name, placeholder, value) {
    return '<textarea name="' + name + '" rows="3" placeholder="' + esc(placeholder || '') + '">' + esc(value || '') + '</textarea>';
  }

  var LEVELS = ['پیش‌دبستانی', 'دبستان', 'متوسطه اول', 'متوسطه دوم'];
  var BRANCHES = [{ value: 'boys', text: 'پسرانه' }, { value: 'girls', text: 'دخترانه' }];

  var FORMS = {
    application: function (v) {
      v = v || {};
      return '<form data-modal-form="application" data-mode="' + (v.mode || 'create') + '">' +
        '<div class="modal__grid">' +
          field('نام دانش‌آموز', input('name', { value: v.name, required: true, placeholder: 'نام و نام خانوادگی' })) +
          field('کد ملی', input('nid', { dir: 'ltr', placeholder: '۰۰۱۲۳۴۵۶۷۸' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('مقطع', select('level', LEVELS, v.level)) +
          field('شعبه', select('branch', BRANCHES, v.branch)) +
        '</div>' +
        '<div class="modal__grid">' +
          field('نام ولی', input('parent', { value: v.parent, required: true })) +
          field('شماره تماس', input('phone', { type: 'tel', dir: 'ltr', value: v.phone, required: true, placeholder: '09xxxxxxxxx' })) +
        '</div>' +
        field('توضیحات', textarea('note', 'توضیحات پذیرش، سابقه تحصیلی یا درخواست خاص…', v.note)) +
        submitButtons(v.mode === 'edit' ? 'ذخیره تغییرات' : 'ثبت پیش‌ثبت‌نام') +
      '</form>';
    },

    student: function (v) {
      v = v || {};
      return '<form data-modal-form="student" data-mode="' + (v.mode || 'create') + '">' +
        '<div class="modal__grid">' +
          field('نام دانش‌آموز', input('name', { value: v.name, required: true })) +
          field('کد دانش‌آموزی', input('code', { dir: 'ltr', value: v.code, placeholder: '۱۴۰۴۱۲۳' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('مقطع', select('level', LEVELS, v.level)) +
          field('کلاس', input('className', { value: v.className, placeholder: 'هفتم الف' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('نام ولی', input('parent', { value: v.parent, required: true })) +
          field('شماره تماس ولی', input('phone', { type: 'tel', dir: 'ltr', placeholder: '09xxxxxxxxx' })) +
        '</div>' +
        field('وضعیت شهریه', select('tuition', ['تسویه‌شده', 'قسط باقی‌مانده', 'معوق'], v.tuition)) +
        submitButtons(v.mode === 'edit' ? 'ذخیره پرونده' : 'ثبت دانش‌آموز') +
      '</form>';
    },

    class: function (v) {
      v = v || {};
      return '<form data-modal-form="class" data-mode="' + (v.mode || 'create') + '">' +
        '<div class="modal__grid">' +
          field('نام کلاس', input('name', { value: v.name, required: true, placeholder: 'هفتم الف' })) +
          field('اتاق', input('room', { value: v.room, placeholder: 'کلاس ۱۰۲' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('مقطع', select('level', LEVELS, v.level)) +
          field('شعبه', select('branch', BRANCHES, v.branch)) +
        '</div>' +
        '<div class="modal__grid">' +
          field('معلم / مربی', input('teacher', { value: v.teacher, required: true })) +
          field('ظرفیت', input('capacity', { type: 'number', dir: 'ltr', value: v.capacity, placeholder: '32' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('تعداد ثبت‌نامی', input('enrolled', { type: 'number', dir: 'ltr', value: v.enrolled, placeholder: '28' })) +
          field('وضعیت', select('status', ['فعال', 'نزدیک تکمیل', 'غیرفعال'], v.status)) +
        '</div>' +
        submitButtons(v.mode === 'edit' ? 'ذخیره کلاس' : 'ساخت کلاس') +
      '</form>';
    },

    staff: function (v) {
      v = v || {};
      return '<form data-modal-form="staff" data-mode="' + (v.mode || 'create') + '">' +
        '<div class="modal__grid">' +
          field('نام همکار', input('name', { value: v.name, required: true })) +
          field('کد پرسنلی', input('code', { dir: 'ltr', value: v.code, placeholder: '۱۰۲۴' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('سمت', select('role', ['دبیر', 'آموزگار', 'مربی', 'مشاور', 'مدیر', 'کادر اداری'], v.role)) +
          field('وضعیت', select('status', ['فعال', 'مرخصی'], v.status)) +
        '</div>' +
        field('درس / حوزه', input('subject', { value: v.subject, required: true, placeholder: 'ریاضی — متوسطه اول' })) +
        field('شماره تماس', input('phone', { type: 'tel', dir: 'ltr', value: v.phone, placeholder: '09xxxxxxxxx' })) +
        submitButtons(v.mode === 'edit' ? 'ذخیره همکار' : 'افزودن همکار') +
      '</form>';
    },

    payment: function (v) {
      v = v || {};
      return '<form data-modal-form="payment" data-mode="create">' +
        field('دانش‌آموز', input('name', { value: v.name, required: true, placeholder: 'نام دانش‌آموز' })) +
        '<div class="modal__grid">' +
          field('بابت', select('item', ['قسط اول', 'قسط دوم', 'قسط سوم آذر', 'ثبت‌نام', 'سایر'], v.item)) +
          field('مبلغ (تومان)', input('amount', { type: 'text', dir: 'ltr', required: true, placeholder: '12,500,000' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('روش پرداخت', select('method', ['کارت‌خوان', 'درگاه اینترنتی', 'واریز بانکی', 'نقدی'])) +
          field('تاریخ', input('date', { value: '۱۴۰۴/۰۸/۲۴', dir: 'ltr' })) +
        '</div>' +
        submitButtons('ثبت پرداخت') +
      '</form>';
    },

    news: function (v) {
      v = v || {};
      return '<form data-modal-form="news" data-mode="' + (v.mode || 'create') + '">' +
        field('عنوان خبر', input('title', { value: v.title, required: true, placeholder: 'عنوان اطلاعیه یا رویداد' })) +
        '<div class="modal__grid">' +
          field('دسته', select('category', ['رویداد', 'اردو', 'افتخارات', 'فرهنگی', 'متوسطه اول', 'متوسطه دوم'], v.category)) +
          field('تاریخ انتشار', input('date', { value: v.date || '۱۴۰۴/۰۸/۲۴', dir: 'ltr' })) +
        '</div>' +
        field('خلاصه خبر', textarea('excerpt', 'چکیده‌ای کوتاه از خبر برای نمایش در سایت…', v.excerpt)) +
        '<label class="switch switch--row"><input type="checkbox" name="visible" checked> <span></span> نمایش فوری در سایت</label>' +
        submitButtons(v.mode === 'edit' ? 'ذخیره خبر' : 'انتشار خبر') +
      '</form>';
    },

    message: function (v) {
      v = v || {};
      return '<form data-modal-form="message" data-mode="create">' +
        field('گیرنده', select('to', ['اولیای دانش‌آموزان', 'کلاس هفتم الف', 'کلاس دهم تجربی ۱', 'کارکنان مجتمع', 'دفتر مدیریت'], v.to)) +
        field('موضوع', input('subject', { value: v.subject, required: true, placeholder: 'موضوع پیام' })) +
        field('متن پیام', textarea('body', 'متن پیام…', v.body)) +
        submitButtons('ارسال پیام') +
      '</form>';
    },

    user: function () {
      return '<form data-modal-form="user" data-mode="create">' +
        '<div class="modal__grid">' +
          field('نام کاربر', input('name', { required: true })) +
          field('شماره تماس', input('phone', { type: 'tel', dir: 'ltr', placeholder: '09xxxxxxxxx' })) +
        '</div>' +
        '<div class="modal__grid">' +
          field('نقش', select('role', ['مدیر مجتمع', 'معاون', 'دبیر', 'حسابدار', 'مشاور'])) +
          field('سطح دسترسی', select('access', ['کامل', 'مدیریت محتوا', 'ثبت نمره و حضور', 'مالی', 'مشاهده'])) +
        '</div>' +
        field('ایمیل ورود', input('email', { type: 'email', dir: 'ltr', required: true, placeholder: 'name@pvesal.ir' })) +
        submitButtons('ساخت کاربر') +
      '</form>';
    }
  };

  function openForm(type, prefill) {
    var builder = FORMS[type];
    if (!builder) return;
    var titles = {
      application: prefill && prefill.mode === 'edit' ? 'ویرایش پیش‌ثبت‌نام' : 'ثبت پیش‌ثبت‌نام جدید',
      student: prefill && prefill.mode === 'edit' ? 'ویرایش پرونده دانش‌آموز' : 'افزودن دانش‌آموز',
      class: prefill && prefill.mode === 'edit' ? 'ویرایش کلاس' : 'ساخت کلاس جدید',
      staff: prefill && prefill.mode === 'edit' ? 'ویرایش همکار' : 'افزودن همکار',
      payment: 'ثبت پرداخت',
      news: prefill && prefill.mode === 'edit' ? 'ویرایش خبر' : 'خبر جدید',
      message: 'پیام جدید',
      user: 'افزودن کاربر'
    };
    openModal(titles[type] || 'فرم', builder(prefill || {}));
  }

  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-modal]');
    if (!trigger) return;
    event.preventDefault();
    openForm(trigger.dataset.modal, {});
  });

  /* =====================================================
     row actions
     ===================================================== */
  function cellText(td) {
    if (!td) return '';
    var strong = td.querySelector('.cell-user strong, .mini-list__body strong');
    if (strong) return strong.textContent.trim();
    var status = td.querySelector('.status');
    if (status) return status.textContent.trim();
    var chip = td.querySelector('.chip');
    if (chip) return chip.textContent.trim();
    return td.textContent.replace(/\s+/g, ' ').trim();
  }

  function rowObject(tr) {
    var table = tr.closest('table');
    if (!table) return [];
    var heads = Array.prototype.map.call(table.tHead.rows[0].cells, function (th) {
      return th.textContent.trim();
    });
    var cells = Array.prototype.map.call(tr.cells, cellText);
    return heads.map(function (head, index) {
      return { label: head, value: cells[index] || '—' };
    });
  }

  function prefillFromRow(viewName, tr) {
    var table = tr.closest('table');
    var cells = Array.prototype.map.call(tr.cells, cellText);
    if (viewName === 'applications') {
      return {
        mode: 'edit',
        name: cells[0],
        level: cells[1],
        branch: cells[2] === 'پسرانه' ? 'boys' : 'girls',
        parent: cells[3],
        phone: cells[4]
      };
    }
    if (viewName === 'students') {
      return {
        mode: 'edit',
        name: cells[0],
        code: cells[1],
        level: cells[2],
        className: cells[3],
        parent: cells[4],
        tuition: cells[5]
      };
    }
    if (viewName === 'staff') {
      return {
        mode: 'edit',
        name: cells[0],
        role: cells[1],
        subject: cells[2],
        phone: cells[3],
        status: cells[4]
      };
    }
    if (viewName === 'news') {
      return {
        mode: 'edit',
        title: cells[0],
        category: cells[1],
        date: cells[2],
        excerpt: 'توضیح کوتاه خبر'
      };
    }
    if (table) return { mode: 'edit', name: cells[0] };
    return { mode: 'edit' };
  }

  var STATUS_TEXT = {
    ok: 'تأییدشده',
    no: 'ردشده',
    review: 'در بررسی'
  };

  function setRowStatus(tr, status) {
    tr.dataset.status = status;
    var badge = tr.querySelector('.status');
    if (badge) {
      badge.className = 'status status--' + status;
      badge.textContent = STATUS_TEXT[status] || status;
    }
  }

  document.addEventListener('click', function (event) {
    var btn = event.target.closest('[data-action]');
    if (!btn) return;
    var action = btn.dataset.action;
    var classCard = btn.closest('.class-card');

    if (classCard) {
      if (action === 'edit') {
        var meta = classCard.querySelectorAll('.class-card__meta span');
        var cap = classCard.querySelector('.class-card__cap b');
        var parts = cap ? cap.textContent.split('/') : [];
        openForm('class', {
          mode: 'edit',
          name: classCard.querySelector('h3').textContent.trim(),
          teacher: meta[0] ? meta[0].textContent.trim() : '',
          room: meta[1] ? meta[1].textContent.trim() : '',
          enrolled: parts[0] ? parts[0].replace(/[^\d۰-۹]/g, '') : '',
          capacity: parts[1] ? parts[1].replace(/[^\d۰-۹]/g, '') : ''
        });
      }
      return;
    }

    var tr = btn.closest('tr');
    if (!tr) return;

    if (action === 'ok' || action === 'no') {
      setRowStatus(tr, action);
      showToast(action === 'ok'
        ? 'درخواست ' + cellText(tr.cells[0]) + ' تأیید شد.'
        : 'درخواست ' + cellText(tr.cells[0]) + ' رد شد.');
      applyViewFilters(currentView);
      return;
    }

    if (action === 'view') {
      var items = rowObject(tr);
      var html = '<dl class="detail-list">' + items.filter(function (item) {
        return item.label !== 'عملیات';
      }).map(function (item) {
        return '<div><dt>' + esc(item.label) + '</dt><dd>' + esc(item.value) + '</dd></div>';
      }).join('') + '</dl>' +
        '<div class="modal__foot" style="margin-top:14px">' +
          '<button class="btn btn--ghost btn--sm" type="button" data-close-modal>بستن</button>' +
          '<button class="btn btn--dark btn--sm" type="button" data-toast="پرونده برای ویرایش باز شد." data-close-modal>ویرایش پرونده</button>' +
        '</div>';
      openModal('جزئیات — ' + cellText(tr.cells[0]), html);
      return;
    }

    if (action === 'edit') {
      var typeMap = { applications: 'application', students: 'student', staff: 'staff', news: 'news', classes: 'class' };
      var type = typeMap[currentView];
      if (type) openForm(type, prefillFromRow(currentView, tr));
      return;
    }

    if (action === 'delete') {
      var row = tr;
      openModal('حذف خبر', '<p style="font-size:11.5px;line-height:2;color:var(--muted)">' +
        'آیا از حذف «' + esc(cellText(tr.cells[0])) + '» مطمئن هستید؟ این عمل قابل بازگشت نیست.</p>' +
        '<div class="modal__foot" style="margin-top:16px">' +
          '<button class="btn btn--ghost btn--sm" type="button" data-close-modal>انصراف</button>' +
          '<button class="btn btn--dark btn--sm" type="button" data-confirm-delete><span class="dot" aria-hidden="true"></span>حذف خبر</button>' +
        '</div>');
      var confirmBtn = modalBody.querySelector('[data-confirm-delete]');
      if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
          row.remove();
          applyViewFilters(currentView);
          closeModal();
          showToast('خبر حذف شد.');
        }, { once: true });
      }
    }
  });

  /* =====================================================
     modal form submit
     ===================================================== */
  var MODAL_TOASTS = {
    application: 'پیش‌ثبت‌نام جدید ثبت شد و در فهرست پذیرش قرار گرفت.',
    student: 'دانش‌آموز جدید به پرونده‌های مجتمع اضافه شد.',
    class: 'کلاس جدید ساخته شد.',
    staff: 'همکار جدید به فهرست کارکنان اضافه شد.',
    payment: 'پرداخت با موفقیت ثبت شد.',
    news: 'خبر جدید در فهرست اخبار ثبت شد.',
    message: 'پیام برای گیرندگان انتخاب‌شده ارسال شد.',
    user: 'کاربر جدید با سطح دسترسی انتخاب‌شده ساخته شد.'
  };

  function addApplicationRow(form) {
    var table = document.querySelector('table[data-table="applications"]');
    if (!table) return;
    var data = new FormData(form);
    var name = data.get('name');
    var level = data.get('level');
    var branch = data.get('branch');
    var parent = data.get('parent');
    var phone = data.get('phone');
    var branchText = branch === 'boys' ? 'پسرانه' : 'دخترانه';
    var tr = document.createElement('tr');
    tr.dataset.status = 'new';
    tr.dataset.level = level;
    tr.dataset.branch = branch;
    tr.innerHTML =
      '<td><span class="cell-user"><span class="avatar avatar--sm">' + esc(String(name).charAt(0)) + '</span><span><strong>' + esc(name) + '</strong><small>' + esc(level) + '</small></span></span></td>' +
      '<td>' + esc(level) + '</td>' +
      '<td>' + branchText + '</td>' +
      '<td>' + esc(parent) + '</td>' +
      '<td class="num">' + esc(phone) + '</td>' +
      '<td>۱۴۰۴/۰۸/۲۴</td>' +
      '<td><span class="status status--new">جدید</span></td>' +
      '<td class="td-actions">' +
        '<button class="icon-mini" type="button" data-action="view" aria-label="مشاهده"><svg class="ic"><use href="#i-eye"/></svg></button>' +
        '<button class="icon-mini icon-mini--ok" type="button" data-action="ok" aria-label="تأیید"><svg class="ic"><use href="#i-check"/></svg></button>' +
        '<button class="icon-mini icon-mini--no" type="button" data-action="no" aria-label="رد"><svg class="ic"><use href="#i-close"/></svg></button>' +
      '</td>';
    table.tBodies[0].insertBefore(tr, table.tBodies[0].firstChild);
  }

  function addNewsRow(form) {
    var table = document.querySelector('table[data-table="news"]');
    if (!table) return;
    var data = new FormData(form);
    var title = data.get('title');
    var category = data.get('category');
    var date = data.get('date');
    var excerpt = data.get('excerpt') || 'بدون خلاصه';
    var visible = data.get('visible') === 'on';
    var tr = document.createElement('tr');
    tr.dataset.status = visible ? 'published' : 'draft';
    tr.innerHTML =
      '<td><span class="cell-user"><span class="cell-thumb"></span><span><strong>' + esc(title) + '</strong><small>' + esc(excerpt) + '</small></span></span></td>' +
      '<td>' + esc(category) + '</td>' +
      '<td>' + esc(date) + '</td>' +
      '<td class="num">۰</td>' +
      '<td><label class="switch"><input type="checkbox"' + (visible ? ' checked' : '') + ' aria-label="نمایش خبر"><span></span></label></td>' +
      '<td class="td-actions">' +
        '<button class="icon-mini" type="button" data-action="edit" aria-label="ویرایش"><svg class="ic"><use href="#i-edit"/></svg></button>' +
        '<button class="icon-mini icon-mini--no" type="button" data-action="delete" aria-label="حذف"><svg class="ic"><use href="#i-trash"/></svg></button>' +
      '</td>';
    table.tBodies[0].insertBefore(tr, table.tBodies[0].firstChild);
  }

  if (modalBody) {
    modalBody.addEventListener('submit', function (event) {
      var form = event.target.closest('form[data-modal-form]');
      if (!form) return;
      event.preventDefault();
      if (!form.reportValidity()) return;

      var type = form.dataset.modalForm;
      var isEdit = form.dataset.mode === 'edit';

      if (!isEdit && type === 'application') addApplicationRow(form);
      if (!isEdit && type === 'news') addNewsRow(form);

      closeModal();
      showToast(isEdit ? 'تغییرات با موفقیت ذخیره شد.' : (MODAL_TOASTS[type] || 'اطلاعات ثبت شد.'));
    });
  }

  /* =====================================================
     content editor drawer
     ===================================================== */
  var editDrawer = document.getElementById('editDrawer');
  var editBackdrop = document.getElementById('editBackdrop');
  var editDrawerTitle = document.getElementById('editDrawerTitle');
  var contentForm = document.getElementById('contentForm');
  var editTitle = document.getElementById('editTitle');
  var editSub = document.getElementById('editSub');
  var editBody = document.getElementById('editBody');
  var editLink = document.getElementById('editLink');
  var editVisible = document.getElementById('editVisible');
  var activeSection = null;

  var CONTENT_SAMPLES = {
    announce: {
      title: 'نوار اعلان بالای سایت',
      sub: 'متن اعلان، لینک و وضعیت نمایش',
      body: 'پیش‌ثبت‌نام سال تحصیلی ۱۴۰۵–۱۴۰۶ آغاز شد — ظرفیت هر شعبه محدود است.',
      link: '#register'
    },
    header: { title: 'هدر و منوی اصلی', sub: 'لوگو، آیتم‌های منو، دکمهٔ ورود و پیش‌ثبت‌نام', body: 'منوی اصلی سایت شامل خانه، درباره مجتمع، مقاطع، امکانات، اخبار، ارتباط با مدیر و تماس با ما.', link: '#register' },
    hero: { title: 'بخش هیرو (صفحه اول)', sub: 'عنوان اصلی، زیرعنوان، دو تصویر و آمار', body: 'اینجا فقط یک مدرسه نیست؛ کارگاه ساختن انسان‌هایی است که آینده را با تربیت می‌سازند.', link: '#register' },
    about: { title: 'درباره مجتمع', sub: 'متن معرفی، اصول تربیتی و تصویر کلاژ', body: 'مجتمع آموزشی شهدای رهپویان وصال از سال ۱۳۸۶ با رویکرد تربیت‌محور در شیراز فعالیت می‌کند.', link: '#about' },
    levels: { title: 'مقاطع تحصیلی', sub: 'کارت‌های مقاطع، سن و توضیحات', body: 'از پیش‌دبستانی تا متوسطه دوم، مسیر رشد دانش‌آموز در چهار مقطع پیوسته طراحی شده است.', link: '#levels' },
    features: { title: 'امکانات و افتخارات', sub: 'بنتوی امکانات، افتخارات و تصاویر', body: 'آزمایشگاه، کارگاه رباتیک، سالن ورزش و کتابخانه از امکانات مجتمع برای رشد همه‌جانبه است.', link: '#features' },
    quote: { title: 'نظر اولیا', sub: 'نقل‌قول‌ها و امتیاز خانواده‌ها', body: 'تجربهٔ خانواده‌ها از همراهی با مجتمع در مسیر تربیت فرزندانشان.', link: '#reviews' },
    news: { title: 'اخبار و رویدادها', sub: 'انتشار، دسته‌بندی و تصاویر اخبار', body: 'آخرین رویدادها، افتخارات و اطلاعیه‌های مجتمع.', link: '#news' },
    register: { title: 'پیش‌ثبت‌نام', sub: 'فرم، متن‌های راهنما و پیام موفقیت', body: 'فرم پیش‌ثبت‌نام آنلاین؛ پس از ثبت، کارشناس پذیرش با شما تماس می‌گیرد.', link: '#register' },
    principal: { title: 'ارتباط با مدیر', sub: 'معرفی، تلفن دفتر و فرم پیام', body: 'پیام‌ها و درخواست‌های حضور برای دفتر مدیریت حاج آقا انجوی نژاد.', link: '#principal' },
    footer: { title: 'فوتر و اطلاعات تماس', sub: 'شعبه‌ها، تلفن‌ها و شبکه‌های اجتماعی', body: 'نشانی و تلفن چهار شعبه، ساعات پاسخگویی و راه‌های ارتباط با روابط عمومی.', link: '#contact' },
    branding: { title: 'رنگ‌ها و لوگو', sub: 'لوگو و پالت رنگی سایت', body: 'سبز تیره، لیمویی، مرجانی و کرم؛ لوگوی رسمی مجتمع.', link: '' },
    seo: { title: 'عنوان و توضیح سایت', sub: 'اطلاعات نمایش در موتورهای جست‌وجو', body: 'تربیت‌محور، از پیش‌دبستانی تا متوسطه دوم، در چهار شعبه پسرانه و دخترانه در شیراز.', link: '' }
  };

  function openContentEditor(section) {
    var row = document.querySelector('.cms-row[data-section="' + section + '"]');
    var data = CONTENT_SAMPLES[section] || {};
    activeSection = section;

    if (row) {
      editTitle.value = row.dataset.title || data.title || '';
      editSub.value = row.dataset.sub || data.sub || '';
      var toggle = row.querySelector('.switch input');
      editVisible.checked = toggle ? toggle.checked : true;
    } else {
      editTitle.value = data.title || '';
      editSub.value = data.sub || '';
      editVisible.checked = true;
    }

    editBody.value = data.body || '';
    editLink.value = data.link || '';
    editDrawerTitle.textContent = data.title || 'ویرایش بخش';
    editDrawer.classList.add('is-open');
    editDrawer.setAttribute('aria-hidden', 'false');
    editBackdrop.classList.add('is-open');
    editBackdrop.setAttribute('aria-hidden', 'false');
    setTimeout(function () { editTitle.focus(); }, 100);
  }

  function closeContentEditor() {
    editDrawer.classList.remove('is-open');
    editDrawer.setAttribute('aria-hidden', 'true');
    editBackdrop.classList.remove('is-open');
    editBackdrop.setAttribute('aria-hidden', 'true');
  }

  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-edit-content]');
    if (!trigger) return;
    openContentEditor(trigger.dataset.editContent);
  });

  var editClose = document.getElementById('editClose');
  var editCancel = document.getElementById('editCancel');
  if (editClose) editClose.addEventListener('click', closeContentEditor);
  if (editCancel) editCancel.addEventListener('click', closeContentEditor);
  if (editBackdrop) editBackdrop.addEventListener('click', closeContentEditor);

  if (contentForm) {
    contentForm.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!editTitle.value.trim()) {
        editTitle.reportValidity();
        return;
      }

      var row = document.querySelector('.cms-row[data-section="' + activeSection + '"]');
      if (row) {
        row.dataset.title = editTitle.value.trim();
        row.dataset.sub = editSub.value.trim();
        row.querySelector('.cms-row__body strong').textContent = editTitle.value.trim();
        row.querySelector('.cms-row__body small').textContent = editSub.value.trim();
        var toggle = row.querySelector('.switch input');
        if (toggle) toggle.checked = editVisible.checked;
      }
      if (CONTENT_SAMPLES[activeSection]) {
        CONTENT_SAMPLES[activeSection].body = editBody.value;
        CONTENT_SAMPLES[activeSection].link = editLink.value;
      }

      closeContentEditor();
      showToast('محتوای «' + editTitle.value.trim() + '» ذخیره شد.');
    });
  }

  /* =====================================================
     CMS reorder + switches
     ===================================================== */
  var cmsList = document.querySelector('.cms-list');

  function updateMoveButtons() {
    if (!cmsList) return;
    var rows = cmsList.querySelectorAll('.cms-row');
    rows.forEach(function (row, index) {
      var up = row.querySelector('[data-move="up"]');
      var down = row.querySelector('[data-move="down"]');
      if (up) up.disabled = index === 0;
      if (down) down.disabled = index === rows.length - 1;
    });
  }

  if (cmsList) {
    cmsList.addEventListener('click', function (event) {
      var btn = event.target.closest('[data-move]');
      if (!btn) return;
      var row = btn.closest('.cms-row');
      if (!row) return;
      if (btn.dataset.move === 'up' && row.previousElementSibling) {
        cmsList.insertBefore(row, row.previousElementSibling);
        showToast('ترتیب بخش‌ها به‌روزرسانی شد.');
      }
      if (btn.dataset.move === 'down' && row.nextElementSibling) {
        cmsList.insertBefore(row.nextElementSibling, row);
        showToast('ترتیب بخش‌ها به‌روزرسانی شد.');
      }
      updateMoveButtons();
    });
  }

  updateMoveButtons();

  document.addEventListener('change', function (event) {
    var input = event.target;
    if (!input.matches('.switch input')) return;

    var cmsRow = input.closest('.cms-row');
    if (cmsRow) {
      showToast('«' + (cmsRow.dataset.title || 'بخش') + '» ' + (input.checked ? 'در سایت نمایش داده می‌شود.' : 'از سایت پنهان شد.'));
      return;
    }

    if (input.closest('table[data-table="news"]')) {
      var newsRow = input.closest('tr');
      if (newsRow) newsRow.dataset.status = input.checked ? 'published' : 'draft';
      showToast(input.checked ? 'خبر در سایت منتشر شد.' : 'خبر از حالت انتشار خارج شد.');
      applyViewFilters(currentView);
    }
  });

  /* =====================================================
     checklist
     ===================================================== */
  document.querySelectorAll('.checklist').forEach(function (list) {
    list.addEventListener('change', function () {
      var boxes = list.querySelectorAll('input[type="checkbox"]');
      var remaining = 0;
      boxes.forEach(function (box) { if (!box.checked) remaining += 1; });

      var card = list.closest('.card');
      var foot = card ? card.querySelector('.admin-foot span') : null;
      if (foot) {
        foot.textContent = remaining === 0 ? 'همهٔ کارهای امروز انجام شد' : remaining + ' کار باقی‌مانده';
      }
    });
  });

  /* =====================================================
     attendance
     ===================================================== */
  document.addEventListener('click', function (event) {
    var attend = event.target.closest('.attend');
    if (!attend) return;
    var group = attend.closest('.attend-group');
    group.querySelectorAll('.attend').forEach(function (item) {
      item.classList.toggle('is-active', item === attend);
      item.setAttribute('aria-pressed', String(item === attend));
    });
  });

  /* =====================================================
     inbox
     ===================================================== */
  var MESSAGES = {
    m1: {
      avatar: 'م', name: 'مریم رضایی', meta: 'ولی دانش‌آموز • سارا رضایی، پایه هفتم',
      time: 'امروز ۱۰:۲۴',
      body: ['سلام و وقت بخیر،', 'سارا روز شنبه به دلیل مراجعه به پزشک غایب بود. گواهی پزشکی را فردا به دفتر تحویل می‌دهیم.', 'لطفاً در صورت امکان، تکالیف آن روز را برای ما ارسال کنید.', 'با تشکر']
    },
    m2: {
      avatar: 'ح', name: 'حسین کریمی', meta: 'ولی دانش‌آموز • محمدطه کریمی، دهم تجربی',
      time: 'امروز ۰۹:۱۰',
      body: ['سلام،', 'برای پیگیری وضعیت آموزشی محمدطه در درس فیزیک، درخواست دیدار با حاج آقا انجوی نژاد را دارم.', 'اگر امکان هماهنگی در روزهای دوشنبه یا سه‌شنبه باشد ممنون می‌شوم.']
    },
    m3: {
      avatar: 'ا', name: 'خانم احمدی', meta: 'دبیر ریاضی • متوسطه اول',
      time: 'دیروز',
      body: ['با سلام،', 'فهرست نمرات میان‌ترم کلاس هفتم الف آماده است و در پنل بارگذاری شد.', 'لطفاً پیش از جلسهٔ اولیا بررسی شود.']
    },
    m4: {
      avatar: 'ز', name: 'زهرا احمدی', meta: 'ولی دانش‌آموز • فاطمه احمدی، پیش‌دبستانی',
      time: 'دیروز',
      body: ['سلام،', 'سؤال من دربارهٔ مبلغ شهریه پیش‌دبستانی و امکان پرداخت اقساطی است.', 'لطفاً راهنمایی بفرمایید.']
    },
    m5: {
      avatar: 'ر', name: 'خانم رحیمی', meta: 'مشاور • مشاوره تربیتی',
      time: '۲ روز پیش',
      body: ['سلام،', 'خلاصهٔ جلسات مشاورهٔ این هفته آماده شد.', 'برای دو پرونده نیاز به هماهنگی با دفتر مدیریت داریم.']
    }
  };

  document.querySelectorAll('.inbox__item').forEach(function (item) {
    item.addEventListener('click', function () {
      document.querySelectorAll('.inbox__item').forEach(function (other) {
        other.classList.toggle('is-active', other === item);
      });
      item.classList.remove('is-unread');

      var unread = document.querySelectorAll('.inbox__item.is-unread').length;
      var chip = document.querySelector('.inbox .card-head .chip');
      if (chip) {
        chip.textContent = unread === 0 ? 'همه خوانده شده' : unread + ' خوانده‌نشده';
        if (unread === 0) chip.classList.remove('chip--coral');
      }

      var data = MESSAGES[item.dataset.message];
      if (!data) return;
      var view = document.querySelector('.mail-view');
      if (!view) return;
      view.querySelector('.mail-view__head .avatar').textContent = data.avatar;
      view.querySelector('.mail-view__head strong').textContent = data.name;
      view.querySelector('.mail-view__head small').textContent = data.meta;
      view.querySelector('.mail-view__head .chip').textContent = data.time;
      view.querySelector('.mail-view__body').innerHTML = data.body.map(function (line) {
        return '<p>' + esc(line) + '</p>';
      }).join('');
    });
  });

  var replyForm = document.getElementById('replyForm');
  var replyText = document.getElementById('replyText');
  if (replyForm) {
    replyForm.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!replyText.value.trim()) {
        showToast('لطفاً متن پاسخ را بنویسید.');
        replyText.focus();
        return;
      }
      replyText.value = '';
      showToast('پاسخ شما برای ولی دانش‌آموز ارسال شد.');
    });
  }

  /* =====================================================
     settings
     ===================================================== */
  document.querySelectorAll('[data-settings-form]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!form.reportValidity()) return;
      showToast('تنظیمات مجتمع با موفقیت ذخیره شد.');
    });
  });

  /* =====================================================
     toasts / exports / pager
     ===================================================== */
  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-toast]');
    if (!trigger) return;
    if (trigger.tagName === 'A') event.preventDefault();
    showToast(trigger.getAttribute('data-toast'));
  });

  var EXPORT_LABELS = {
    applications: 'فهرست پیش‌ثبت‌نام‌ها',
    students: 'فهرست دانش‌آموزان',
    finance: 'گزارش مالی',
    reports: 'گزارش عملکرد مجتمع',
    'reports-excel': 'گزارش اکسل مجتمع'
  };

  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-export]');
    if (!trigger) return;
    showToast((EXPORT_LABELS[trigger.dataset.export] || 'فایل خروجی') + ' آمادهٔ دانلود شد.');
  });

  document.querySelectorAll('.pager__btn').forEach(function (button) {
    button.addEventListener('click', function () {
      if (button.disabled) return;
      var pager = button.closest('.pager');
      if (!pager) return;
      if (/^\d+$/.test(button.textContent.trim())) {
        pager.querySelectorAll('.pager__btn').forEach(function (item) {
          item.classList.toggle('is-active', item === button);
        });
        showToast('صفحهٔ ' + button.textContent.trim() + ' نمایش داده شد.');
      } else {
        showToast('در نسخهٔ نهایی، فهرست کامل بارگذاری می‌شود.');
      }
    });
  });

  /* =====================================================
     keyboard
     ===================================================== */
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (modal && modal.classList.contains('is-open')) {
      closeModal();
      return;
    }
    if (editDrawer && editDrawer.classList.contains('is-open')) {
      closeContentEditor();
      return;
    }
    if (notifPop && notifPop.classList.contains('is-open')) {
      closeNotif();
      return;
    }
    if (body.classList.contains('drawer-open')) closeDrawer(true);
  });

  /* =====================================================
     init
     ===================================================== */
  var initialView = (window.location.hash || '').replace('#', '');
  if (initialView && VIEW_TITLES[initialView] && initialView !== 'dashboard') {
    setView(initialView, true);
  } else {
    applyViewFilters('dashboard');
  }

  Object.keys(VIEW_TITLES).forEach(function (name) {
    applyViewFilters(name);
  });
})();
