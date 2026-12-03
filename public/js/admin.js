/**
 * Dream Imagine Admin Dashboard — Mobile Slide Menu, Toggles & Live Image Preview
 */
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  /* 1. Left Slide Sidebar Drawer (Mobile) */
  var sidebar = document.getElementById('admSidebar');
  var overlay = document.getElementById('admOverlay');
  var openBtn = document.getElementById('admMenuOpen');
  var closeBtn = document.getElementById('admMenuClose');

  function setSidebar(open) {
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('open', open);
    overlay.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (openBtn) openBtn.addEventListener('click', function () { setSidebar(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { setSidebar(false); });
  if (overlay) overlay.addEventListener('click', function () { setSidebar(false); });

  /* 2. Collapsible Edit / Add Panels */
  document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-toggle-target');
      var panel = document.getElementById(id);
      if (panel) {
        panel.classList.toggle('open');
      }
    });
  });

  /* 3. Live Image Upload Preview */
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var targetId = input.getAttribute('data-preview');
      var img = document.getElementById(targetId);
      if (img && input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) { img.src = e.target.result; };
        reader.readAsDataURL(input.files[0]);
      }
    });
  });

  /* 4. Accent Color Preset Swatches */
  document.querySelectorAll('[data-color-swatch]').forEach(function (swatch) {
    swatch.addEventListener('click', function () {
      var color = swatch.getAttribute('data-color-swatch');
      var picker = document.getElementById('accentColorInput');
      if (picker && color) picker.value = color;
    });
  });

  /* 5. Delete Confirmation */
  document.querySelectorAll('.js-confirm-delete').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
});
