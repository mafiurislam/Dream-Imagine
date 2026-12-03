/**
 * Dream Imagine — Refined Light Frontend Interactions & Smooth Sliders
 */
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  /* 1. Sticky header & Scroll progress & Back-to-top */
  var header = document.getElementById('siteHeader');
  var progressBar = document.getElementById('scrollProgress');
  var backToTop = document.getElementById('backToTop');

  window.addEventListener('scroll', function () {
    var scrollY = window.scrollY || document.documentElement.scrollTop;
    if (header) header.classList.toggle('scrolled', scrollY > 30);
    if (backToTop) backToTop.classList.toggle('visible', scrollY > 420);

    if (progressBar) {
      var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      var pct = docHeight > 0 ? (scrollY / docHeight) * 100 : 0;
      progressBar.style.width = pct + '%';
    }
  }, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* 2. Mobile Slide Navigation Drawer */
  var openBtn = document.getElementById('mobileMenuOpen');
  var closeBtn = document.getElementById('mobileMenuClose');
  var drawer = document.getElementById('mobileDrawer');
  var overlay = document.getElementById('mobileDrawerOverlay');

  function toggleDrawer(open) {
    if (!drawer || !overlay) return;
    drawer.classList.toggle('open', open);
    overlay.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (openBtn) openBtn.addEventListener('click', function () { toggleDrawer(true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { toggleDrawer(false); });
  if (overlay) overlay.addEventListener('click', function () { toggleDrawer(false); });

  document.querySelectorAll('#mobileDrawer a').forEach(function (link) {
    link.addEventListener('click', function () { toggleDrawer(false); });
  });

  /* 3. Smooth Scroll-Reveal Sliding Animations */
  var revealEls = document.querySelectorAll('.slide-reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* 4. Reusable Horizontal Slider Initializer (Hero & Testimonials) */
  function initSlider(opts) {
    var track = document.getElementById(opts.trackId);
    if (!track || track.children.length <= 1) return;

    var slides = Array.from(track.children);
    var total = slides.length;
    var index = 0;
    var timer = null;
    var prevBtn = document.getElementById(opts.prevId);
    var nextBtn = document.getElementById(opts.nextId);
    var dots = document.querySelectorAll(opts.dotSelector);
    var viewport = track.parentElement;

    function go(i) {
      index = (i + total) % total;
      track.style.transform = 'translateX(-' + (index * 100) + '%)';
      slides.forEach(function (s, idx) { s.classList.toggle('active', idx === index); });
      dots.forEach(function (d, idx) { d.classList.toggle('active', idx === index); });
    }

    function start() {
      stop();
      timer = setInterval(function () { go(index + 1); }, opts.interval || 5200);
    }

    function stop() {
      if (timer) clearInterval(timer);
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { go(index - 1); start(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { go(index + 1); start(); });

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        go(parseInt(dot.getAttribute('data-index'), 10) || 0);
        start();
      });
    });

    if (viewport) {
      viewport.addEventListener('mouseenter', stop);
      viewport.addEventListener('mouseleave', start);

      var touchStartX = 0;
      viewport.addEventListener('touchstart', function (e) {
        touchStartX = e.changedTouches[0].clientX;
      }, { passive: true });
      viewport.addEventListener('touchend', function (e) {
        var delta = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(delta) > 45) {
          go(delta > 0 ? index + 1 : index - 1);
          start();
        }
      }, { passive: true });
    }

    go(0);
    start();
  }

  initSlider({
    trackId: 'heroSliderTrack',
    prevId: 'heroPrev',
    nextId: 'heroNext',
    dotSelector: '.hero-dot',
    interval: 4800
  });

  initSlider({
    trackId: 'testiSliderTrack',
    prevId: 'testiPrev',
    nextId: 'testiNext',
    dotSelector: '.testi-dot',
    interval: 5500
  });

  /* 5. Portfolio Category Filtering */
  var filterBtns = document.querySelectorAll('.filter-pill');
  var projectItems = document.querySelectorAll('.portfolio-item');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var filter = btn.getAttribute('data-filter');
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      projectItems.forEach(function (item) {
        var cat = item.getAttribute('data-category');
        var show = (filter === 'all' || cat === filter);
        item.classList.toggle('hidden-item', !show);
      });
    });
  });

  /* 6. Sliding Lightbox Gallery Viewer */
  var lightbox = document.getElementById('imageLightbox');
  var lbImg = document.getElementById('lightboxImg');
  var lbTitle = document.getElementById('lightboxTitle');
  var lbSub = document.getElementById('lightboxSub');
  var lbClose = document.getElementById('lightboxClose');
  var lbPrev = document.getElementById('lightboxPrev');
  var lbNext = document.getElementById('lightboxNext');
  var galleryItems = [];
  var galleryIdx = 0;

  function collectVisibleGallery() {
    galleryItems = Array.from(document.querySelectorAll('.project-media')).filter(function (el) {
      var card = el.closest('.portfolio-item');
      return !card || !card.classList.contains('hidden-item');
    });
  }

  function showGalleryAt(idx) {
    if (!galleryItems.length) return;
    galleryIdx = (idx + galleryItems.length) % galleryItems.length;
    var el = galleryItems[galleryIdx];
    if (lbImg) lbImg.src = el.getAttribute('data-img') || '';
    if (lbTitle) lbTitle.textContent = el.getAttribute('data-title') || '';
    if (lbSub) lbSub.textContent = el.getAttribute('data-location') || '';
  }

  function openLightbox(triggerEl) {
    if (!lightbox) return;
    collectVisibleGallery();
    var idx = galleryItems.indexOf(triggerEl);
    showGalleryAt(idx >= 0 ? idx : 0);
    lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('open');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.project-media').forEach(function (el) {
    el.addEventListener('click', function () { openLightbox(el); });
  });

  if (lbClose) lbClose.addEventListener('click', closeLightbox);
  if (lbPrev) lbPrev.addEventListener('click', function () { showGalleryAt(galleryIdx - 1); });
  if (lbNext) lbNext.addEventListener('click', function () { showGalleryAt(galleryIdx + 1); });
  if (lightbox) {
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) closeLightbox();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (!lightbox || !lightbox.classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') showGalleryAt(galleryIdx - 1);
    if (e.key === 'ArrowRight') showGalleryAt(galleryIdx + 1);
  });

  /* 7. QR Lightbox Modal */
  var qrCard = document.getElementById('footerQrTrigger');
  if (qrCard && lightbox) {
    qrCard.addEventListener('click', function () {
      galleryItems = [qrCard];
      if (lbImg) lbImg.src = qrCard.getAttribute('data-img') || '';
      if (lbTitle) lbTitle.textContent = qrCard.getAttribute('data-title') || 'Scan Website QR';
      if (lbSub) lbSub.textContent = qrCard.getAttribute('data-location') || '';
      lightbox.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
  }

  /* 8. Toast Helper & AJAX Consultation Form */
  function showToast(message) {
    var existing = document.getElementById('siteToast');
    if (existing) existing.remove();
    var toast = document.createElement('div');
    toast.id = 'siteToast';
    toast.className = 'toast-banner';
    toast.innerHTML = '<i class="fas fa-check-circle" style="color:#6EE7B7;"></i><span></span>';
    toast.querySelector('span').textContent = message;
    document.body.appendChild(toast);
    requestAnimationFrame(function () { toast.classList.add('show'); });
    setTimeout(function () {
      toast.classList.remove('show');
      setTimeout(function () { toast.remove(); }, 350);
    }, 4500);
  }

  document.querySelectorAll('.js-consultation-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('button[type="submit"]');
      var origHtml = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
      }

      fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new FormData(form)
      })
        .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
        .then(function (res) {
          if (res.ok && res.data.ok) {
            form.reset();
            showToast(res.data.message || 'Consultation request submitted!');
          } else {
            showToast((res.data && res.data.message) || 'Please check the required fields and try again.');
          }
        })
        .catch(function () {
          showToast('Something went wrong. Please try again or reach us on WhatsApp.');
        })
        .finally(function () {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
          }
        });
    });
  });
});
