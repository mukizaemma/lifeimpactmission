/**
 * Impact Life Mission — lightweight image viewer.
 *
 * Any <a href="large.jpg" data-lightbox="group" data-caption="…"> opens a full-screen
 * viewer. Links sharing the same group can be browsed with the arrows, keyboard
 * (← → Esc) or a swipe on phones. Click the dark background or × to close.
 */
(function () {
  'use strict';

  if (window.__ilmLightboxLoaded) return;
  window.__ilmLightboxLoaded = true;

  var box, img, caption, counter, prevBtn, nextBtn, closeBtn;
  var items = [];
  var index = 0;
  var lastFocus = null;

  function build() {
    // wire:navigate swaps <body>, so rebuild if the viewer was removed.
    if (box && document.body.contains(box)) return;
    box = document.createElement('div');
    box.className = 'ilm-lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', 'Photo viewer');
    box.innerHTML =
      '<span class="ilm-lightbox__counter" aria-live="polite"></span>' +
      '<button type="button" class="ilm-lightbox__btn ilm-lightbox__close" aria-label="Close">&#10005;</button>' +
      '<button type="button" class="ilm-lightbox__btn ilm-lightbox__prev" aria-label="Previous photo">&#8249;</button>' +
      '<figure class="ilm-lightbox__figure">' +
      '<img class="ilm-lightbox__img" alt="">' +
      '<figcaption class="ilm-lightbox__caption"></figcaption>' +
      '</figure>' +
      '<button type="button" class="ilm-lightbox__btn ilm-lightbox__next" aria-label="Next photo">&#8250;</button>';
    document.body.appendChild(box);

    img = box.querySelector('.ilm-lightbox__img');
    caption = box.querySelector('.ilm-lightbox__caption');
    counter = box.querySelector('.ilm-lightbox__counter');
    prevBtn = box.querySelector('.ilm-lightbox__prev');
    nextBtn = box.querySelector('.ilm-lightbox__next');
    closeBtn = box.querySelector('.ilm-lightbox__close');

    prevBtn.addEventListener('click', function (e) { e.stopPropagation(); show(index - 1); });
    nextBtn.addEventListener('click', function (e) { e.stopPropagation(); show(index + 1); });
    closeBtn.addEventListener('click', close);
    box.addEventListener('click', function (e) {
      if (e.target === box || e.target.classList.contains('ilm-lightbox__figure')) close();
    });
    img.addEventListener('load', function () { img.classList.remove('is-loading'); });

    // Swipe left / right on touch screens.
    var startX = null;
    box.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', function (e) {
      if (startX === null) return;
      var dx = e.changedTouches[0].clientX - startX;
      startX = null;
      if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
    });
  }

  function show(i) {
    if (!items.length) return;
    index = (i + items.length) % items.length;
    var item = items[index];
    img.classList.add('is-loading');
    img.src = item.href;
    img.alt = item.caption || 'Photo ' + (index + 1);
    caption.textContent = item.caption || '';
    var many = items.length > 1;
    counter.textContent = many ? (index + 1) + ' / ' + items.length : '';
    prevBtn.hidden = !many;
    nextBtn.hidden = !many;

    // Preload neighbours for instant navigation.
    if (many) {
      [index + 1, index - 1].forEach(function (n) {
        var pre = new Image();
        pre.src = items[(n + items.length) % items.length].href;
      });
    }
  }

  function open(group, start) {
    build();
    var links = Array.prototype.slice.call(document.querySelectorAll('a[data-lightbox="' + group + '"]'));
    items = links.map(function (a) { return { href: a.getAttribute('href'), caption: a.dataset.caption || '' }; });
    lastFocus = document.activeElement;
    show(Math.max(0, links.indexOf(start)));
    box.classList.add('is-open');
    document.body.classList.add('ilm-lightbox-open');
    closeBtn.focus();
  }

  function close() {
    if (!box || !box.classList.contains('is-open')) return;
    box.classList.remove('is-open');
    document.body.classList.remove('ilm-lightbox-open');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  document.addEventListener('click', function (e) {
    var link = e.target.closest && e.target.closest('a[data-lightbox]');
    if (!link) return;
    e.preventDefault();
    open(link.dataset.lightbox, link);
  });

  document.addEventListener('keydown', function (e) {
    if (!box || !box.classList.contains('is-open')) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowRight') show(index + 1);
    else if (e.key === 'ArrowLeft') show(index - 1);
    else if (e.key === 'Tab') {
      // Keep keyboard focus inside the viewer.
      var focusable = [closeBtn, prevBtn, nextBtn].filter(function (b) { return !b.hidden; });
      var pos = focusable.indexOf(document.activeElement);
      e.preventDefault();
      focusable[(pos + (e.shiftKey ? -1 : 1) + focusable.length) % focusable.length].focus();
    }
  });

  // Leaving the page with wire:navigate must not leave the viewer open.
  document.addEventListener('livewire:navigating', close);
})();
