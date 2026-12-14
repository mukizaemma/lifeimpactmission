/**
 * Thumbnail preview for multi-image uploads in the admin.
 *
 * <input type="file" multiple data-ilm-preview="#targetDiv">
 * <button type="submit" data-ilm-preview-submit>
 *
 * Shows every selected photo (after ilm-image-upload.js has resized it), lets the admin
 * remove a photo before uploading, lists photos that could not be used, and keeps the
 * upload button disabled while photos are still being prepared.
 */
(function () {
  'use strict';

  if (window.__ilmUploadPreviewLoaded) return;
  window.__ilmUploadPreviewLoaded = true;

  var urls = new WeakMap();

  function target(input) {
    var selector = input.getAttribute('data-ilm-preview');
    return selector ? document.querySelector(selector) : null;
  }

  function submitButton(input) {
    return input.form ? input.form.querySelector('[data-ilm-preview-submit]') : null;
  }

  function sizeLabel(bytes) {
    return bytes >= 1024 * 1024 ? (bytes / 1024 / 1024).toFixed(1) + ' MB' : Math.round(bytes / 1024) + ' KB';
  }

  function escapeHtml(text) {
    return String(text).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function revoke(box) {
    (urls.get(box) || []).forEach(function (u) { URL.revokeObjectURL(u); });
    urls.set(box, []);
  }

  function setBusy(input, busy) {
    var btn = submitButton(input);
    if (!btn) return;
    btn.disabled = busy || !input.files || !input.files.length;
    if (!btn.dataset.label) btn.dataset.label = btn.innerHTML;
    btn.innerHTML = busy ? '<span class="spinner-border spinner-border-sm"></span> Preparing photos…' : btn.dataset.label;
  }

  function render(input, state) {
    var box = target(input);
    if (!box) return;
    revoke(box);

    var files = Array.prototype.slice.call(input.files || []);
    var made = [];
    var html = '';

    if (files.length) {
      html += '<div class="ilm-upload-preview__head">' +
        (state.busy ? 'Preparing ' : '') + files.length + ' photo' + (files.length === 1 ? '' : 's') +
        (state.busy ? '…' : ' ready to upload') + '</div>';
      html += '<div class="ilm-upload-preview__grid">';
      files.forEach(function (file, i) {
        var url = URL.createObjectURL(file);
        made.push(url);
        html += '<div class="ilm-upload-preview__item' + (state.busy ? ' is-busy' : '') + '">' +
          '<img src="' + url + '" alt="">' +
          (state.busy ? '' : '<button type="button" class="ilm-upload-preview__remove" data-remove="' + i + '" aria-label="Remove ' + escapeHtml(file.name) + '">&times;</button>') +
          '<span class="ilm-upload-preview__meta" title="' + escapeHtml(file.name) + '">' + escapeHtml(file.name) + '<br>' + sizeLabel(file.size) + '</span>' +
          '</div>';
      });
      html += '</div>';
    }

    if (state.failed && state.failed.length) {
      html += '<div class="alert alert-warning py-2 mt-2 mb-0 small"><strong>Not added:</strong><ul class="mb-0 ps-3">' +
        state.failed.map(function (f) { return '<li>' + escapeHtml(f.name) + ' — ' + escapeHtml(f.message) + '</li>'; }).join('') +
        '</ul></div>';
    }

    urls.set(box, made);
    box.innerHTML = html;
    box.dataset.failed = JSON.stringify(state.failed || []);
  }

  function isPreviewInput(el) {
    return el && el.matches && el.matches('input[type="file"][data-ilm-preview]');
  }

  // Selection made: show the photos straight away while they are resized.
  document.addEventListener('change', function (e) {
    var input = e.target;
    if (!isPreviewInput(input)) return;
    var busy = input.dataset.ilmBound === '1';
    render(input, { busy: busy, failed: [] });
    setBusy(input, busy);
  });

  document.addEventListener('ilm:files-ready', function (e) {
    var input = e.target;
    if (!isPreviewInput(input)) return;
    render(input, { busy: false, failed: (e.detail && e.detail.failed) || [] });
    setBusy(input, false);
  });

  // Remove one photo before uploading.
  document.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest('.ilm-upload-preview__remove');
    if (!btn) return;
    var box = btn.closest('.ilm-upload-preview');
    var input = document.querySelector('input[data-ilm-preview="#' + box.id + '"]');
    if (!input) return;

    var removeAt = parseInt(btn.dataset.remove, 10);
    var dt = new DataTransfer();
    Array.prototype.forEach.call(input.files, function (file, i) {
      if (i !== removeAt) dt.items.add(file);
    });
    input.files = dt.files;
    if (!dt.files.length) input.value = '';

    var failed = [];
    try { failed = JSON.parse(box.dataset.failed || '[]'); } catch (err) { failed = []; }
    render(input, { busy: false, failed: failed });
    setBusy(input, false);
  });
})();
