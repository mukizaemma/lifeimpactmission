/**
 * Impact Life Mission — SweetAlert feedback for every form on the site.
 *
 *  - Flash messages after a redirect (success / error / warning / info, validation errors)
 *    come from <script type="application/json" id="ilm-flash"> in the layout.
 *  - Every normal form shows a "Saving…" state and blocks double submits.
 *  - [data-confirm] on a form or link (and legacy onclick="return confirm('…')") asks first.
 *  - Livewire components can call $this->dispatch('ilm-alert', type: 'success', message: '…').
 *
 * Requires SweetAlert2 (window.Swal). Falls back to alert()/confirm() if it is missing.
 */
(function () {
  'use strict';

  // Livewire's wire:navigate may evaluate this file again: register handlers once.
  if (window.__ilmAlertsLoaded) {
    return;
  }
  window.__ilmAlertsLoaded = true;

  var BRAND = '#b87030';
  var TITLES = { success: 'Done!', error: 'Something went wrong', warning: 'Please note', info: 'Info', question: 'Are you sure?' };

  function swalReady() {
    return typeof window.Swal !== 'undefined';
  }

  window.ilmAlert = function (type, message, title) {
    type = TITLES[type] ? type : 'info';
    if (!swalReady()) {
      window.alert(message);
      return Promise.resolve();
    }
    return Swal.fire({
      icon: type,
      title: title || TITLES[type],
      html: message,
      confirmButtonColor: BRAND,
      confirmButtonText: 'OK'
    });
  };

  window.ilmToast = function (type, message) {
    if (!swalReady()) return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: type || 'success',
      title: message,
      showConfirmButton: false,
      timer: 2200,
      timerProgressBar: true
    });
  };

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function showFlash() {
    var node = document.getElementById('ilm-flash');
    if (!node || node.dataset.shown) return;
    node.dataset.shown = '1';

    var data;
    try {
      data = JSON.parse(node.textContent || '{}');
    } catch (e) {
      return;
    }

    if (data.errors && data.errors.length) {
      var list = '<ul style="text-align:left;margin:0;padding-left:1.2em">' +
        data.errors.map(function (e) { return '<li>' + escapeHtml(e) + '</li>'; }).join('') + '</ul>';
      window.ilmAlert('error', list, 'Please check the form');
      return;
    }

    var order = ['error', 'warning', 'success', 'info'];
    for (var i = 0; i < order.length; i++) {
      if (data[order[i]]) {
        window.ilmAlert(order[i], escapeHtml(data[order[i]]));
        return;
      }
    }
  }

  function askConfirm(message, confirmText) {
    if (!swalReady()) return Promise.resolve(window.confirm(message));
    return Swal.fire({
      icon: 'warning',
      title: 'Are you sure?',
      text: message,
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: confirmText || 'Yes, continue',
      cancelButtonText: 'Cancel',
      reverseButtons: true,
      focusCancel: true
    }).then(function (r) { return r.isConfirmed; });
  }

  function showSaving(form) {
    var label = form.dataset.loading || 'Saving…';
    form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])').forEach(function (b) {
      b.disabled = true;
    });
    if (!swalReady()) return;
    Swal.fire({
      title: label,
      text: 'Please wait a moment.',
      allowOutsideClick: false,
      allowEscapeKey: false,
      showConfirmButton: false,
      didOpen: function () { Swal.showLoading(); }
    });
  }

  function isLivewireForm(form) {
    for (var i = 0; i < form.attributes.length; i++) {
      if (form.attributes[i].name.indexOf('wire:submit') === 0) return true;
    }
    return false;
  }

  /** Turn legacy onclick="return confirm('…')" into data-confirm so SweetAlert handles it. */
  function upgradeLegacyConfirms(root) {
    (root || document).querySelectorAll('[onclick*="confirm("]').forEach(function (el) {
      var match = /confirm\((['"])([\s\S]*?)\1\)/.exec(el.getAttribute('onclick'));
      el.setAttribute('data-confirm', match ? match[2] : 'Are you sure?');
      el.removeAttribute('onclick');
    });
  }

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!(form instanceof HTMLFormElement) || isLivewireForm(form) || form.hasAttribute('data-no-alert')) return;
    if (form.dataset.submitting === '1') {
      event.preventDefault();
      return;
    }

    if (form.dataset.confirm && form.dataset.confirmed !== '1') {
      event.preventDefault();
      askConfirm(form.dataset.confirm, form.dataset.confirmButton).then(function (ok) {
        if (!ok) return;
        form.dataset.confirmed = '1';
        form.dataset.submitting = '1';
        showSaving(form);
        HTMLFormElement.prototype.submit.call(form);
      });
      return;
    }

    form.dataset.submitting = '1';
    showSaving(form);
  }, true);

  document.addEventListener('click', function (event) {
    var link = event.target.closest && event.target.closest('a[data-confirm], button[data-confirm]:not([type="submit"])');
    if (!link) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    askConfirm(link.dataset.confirm, link.dataset.confirmButton).then(function (ok) {
      if (!ok) return;
      if (link.tagName === 'A' && link.href) {
        if (swalReady()) Swal.fire({ title: 'Working…', allowOutsideClick: false, showConfirmButton: false, didOpen: function () { Swal.showLoading(); } });
        window.location.href = link.href;
      }
    });
  }, true);

  // Livewire components: $this->dispatch('ilm-alert', type: 'success', message: '…')
  window.addEventListener('ilm-alert', function (event) {
    var detail = event.detail || {};
    if (Array.isArray(detail)) detail = detail[0] || {};
    window.ilmAlert(detail.type || 'success', escapeHtml(detail.message || ''), detail.title);
  });

  // Coming back with the browser's back button must not leave a spinner open.
  window.addEventListener('pageshow', function (event) {
    if (event.persisted && swalReady()) Swal.close();
    document.querySelectorAll('form[data-submitting]').forEach(function (f) {
      delete f.dataset.submitting;
      f.querySelectorAll('[disabled]').forEach(function (b) { b.disabled = false; });
    });
  });

  function init() {
    upgradeLegacyConfirms();
    showFlash();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
  document.addEventListener('livewire:navigated', init);
})();
