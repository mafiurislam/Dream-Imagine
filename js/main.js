/**
 * Dream Imagine Interior & Furniture - Interactive JavaScript & jQuery Logic
 */

/* ──────────────────────────────────────────────────────────────────
   Always scroll to top on page load / refresh (banquate pattern)
   ────────────────────────────────────────────────────────────────── */
if ('scrollRestoration' in history) {
  history.scrollRestoration = 'manual';
}
window.scrollTo({ top: 0, left: 0, behavior: 'instant' });

$(document).ready(function () {
  'use strict';

  /* ──────────────────────────────────────────────────────────────
     1. PRELOADER — fade out after page load (banquate pattern)
     ────────────────────────────────────────────────────────────── */
  var preloader = document.getElementById('preloader');
  if (preloader) {
    var hidePreloader = function () {
      preloader.classList.add('hidden');
    };
    // Hide when fully loaded
    $(window).on('load', function () {
      setTimeout(hidePreloader, 500);
    });
    // Fallback safety
    setTimeout(hidePreloader, 2800);
  }

  /* ──────────────────────────────────────────────────────────────
     2. SCROLL PROGRESS BAR (banquate pattern)
     ────────────────────────────────────────────────────────────── */
  var progressBar = document.getElementById('scroll-progress');
  if (progressBar) {
    $(window).on('scroll', function () {
      var winScroll = document.documentElement.scrollTop || document.body.scrollTop;
      var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      var scrolled = height > 0 ? (winScroll / height) * 100 : 0;
      progressBar.style.width = scrolled + '%';
    });
  }

  /* ──────────────────────────────────────────────────────────────
     3. BACK TO TOP BUTTON (banquate pattern)
     ────────────────────────────────────────────────────────────── */
  var backToTopBtn = document.getElementById('back-to-top');
  if (backToTopBtn) {
    $(window).on('scroll', function () {
      if ($(this).scrollTop() > 400) {
        $(backToTopBtn).addClass('active');
      } else {
        $(backToTopBtn).removeClass('active');
      }
    });
    $(backToTopBtn).on('click', function (e) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: 0 }, 600, 'swing');
    });
  }

  /* ──────────────────────────────────────────────────────────────
     4. CUSTOM GOLD CURSOR (desktop only — banquate pattern)
     ────────────────────────────────────────────────────────────── */
  var isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
  var cursorDot      = document.getElementById('custom-cursor');
  var cursorFollower = document.getElementById('custom-cursor-follower');

  if (!isTouchDevice && cursorDot && cursorFollower) {
    // Show cursor elements
    cursorDot.style.display      = 'block';
    cursorFollower.style.display = 'block';

    var mouseX = 0, mouseY = 0;
    var followerX = 0, followerY = 0;

    document.addEventListener('mousemove', function (e) {
      mouseX = e.clientX;
      mouseY = e.clientY;
      cursorDot.style.left = mouseX + 'px';
      cursorDot.style.top  = mouseY + 'px';
    });

    // Smooth follower physics (banquate lazy-follow)
    function animateFollower() {
      followerX += (mouseX - followerX) * 0.12;
      followerY += (mouseY - followerY) * 0.12;
      cursorFollower.style.left = followerX + 'px';
      cursorFollower.style.top  = followerY + 'px';
      requestAnimationFrame(animateFollower);
    }
    animateFollower();

    // Enlarge on interactive elements
    $('a, button, [role="button"], .portfolio-filter-btn').on('mouseenter', function () {
      cursorDot.style.width      = '16px';
      cursorDot.style.height     = '16px';
      cursorDot.style.background = '#e8c97d';
      cursorFollower.style.borderColor = 'rgba(232, 201, 125, 0.85)';
      cursorFollower.style.width  = '44px';
      cursorFollower.style.height = '44px';
    }).on('mouseleave', function () {
      cursorDot.style.width      = '10px';
      cursorDot.style.height     = '10px';
      cursorDot.style.background = 'var(--gold-primary, #c9a84c)';
      cursorFollower.style.borderColor = 'rgba(201, 168, 76, 0.55)';
      cursorFollower.style.width  = '34px';
      cursorFollower.style.height = '34px';
    });
  }

  /* ──────────────────────────────────────────────────────────────
     5. BUTTON RIPPLE EFFECT (banquate pattern)
     ────────────────────────────────────────────────────────────── */
  $(document).on('click', '.btn-gold, .btn-whatsapp, .btn-outline-gold, .btn-dark-sm', function (e) {
    var btn  = $(this);
    var rect = this.getBoundingClientRect();
    var x    = e.clientX - rect.left;
    var y    = e.clientY - rect.top;
    var rippleSize = Math.max(rect.width, rect.height);

    var ripple = $('<span class="ripple-effect"></span>').css({
      left:         x - rippleSize / 2 + 'px',
      top:          y - rippleSize / 2 + 'px',
      width:        rippleSize + 'px',
      height:       rippleSize + 'px'
    });

    btn.append(ripple);
    setTimeout(function () { ripple.remove(); }, 700);
  });

  /* ──────────────────────────────────────────────────────────────
     6. GLASS ALERT NOTIFICATION SYSTEM (banquate pattern)
     ────────────────────────────────────────────────────────────── */
  window.showGlassAlert = function (message, type) {
    type = type || 'success';
    // Remove any existing alerts
    $('.glass-alert-container').remove();

    var iconMap = {
      success: 'fa-check-circle',
      warning: 'fa-exclamation-triangle',
      error:   'fa-times-circle',
      info:    'fa-info-circle'
    };

    var container = $('<div class="glass-alert-container ' + type + '">' +
      '<div class="glass-alert-content">' +
        '<i class="fas ' + (iconMap[type] || 'fa-info-circle') + ' glass-alert-icon"></i>' +
        '<span class="glass-alert-message">' + message + '</span>' +
      '</div>' +
    '</div>');

    $('body').append(container);

    // Animate in
    setTimeout(function () { container.addClass('show'); }, 10);

    // Auto-dismiss after 4s
    setTimeout(function () {
      container.removeClass('show');
      setTimeout(function () { container.remove(); }, 400);
    }, 4000);
  };

  /* ──────────────────────────────────────────────────────────────
     7. Highlight Active Page Link
     ────────────────────────────────────────────────────────────── */
  var currentPath = window.location.pathname.split('/').pop() || 'index.html';
  $('.navbar-nav .nav-link').each(function () {
    var href = $(this).attr('href');
    if (href === currentPath) {
      $('.navbar-nav .nav-link').removeClass('active');
      $(this).addClass('active');
    }
  });

  /* ──────────────────────────────────────────────────────────────
     8. Sticky Navbar Scroll Effect
     ────────────────────────────────────────────────────────────── */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 50) {
      $('.main-navbar').addClass('scrolled');
    } else {
      $('.main-navbar').removeClass('scrolled');
    }
  });

  /* ──────────────────────────────────────────────────────────────
     9. Smooth Scroll for internal hash links
     ────────────────────────────────────────────────────────────── */
  $('a[href^="#"]').on('click', function (e) {
    var target = $(this.getAttribute('href'));
    if (target.length) {
      e.preventDefault();
      $('html, body').stop().animate(
        { scrollTop: target.offset().top - 75 },
        850,
        'swing'
      );
      if ($('.navbar-collapse').hasClass('show')) {
        $('.navbar-toggler').click();
      }
    }
  });

  /* ──────────────────────────────────────────────────────────────
     10. Portfolio Category Filtering Logic
     ────────────────────────────────────────────────────────────── */
  $('.portfolio-filter-btn').on('click', function () {
    var filterValue = $(this).attr('data-filter');
    $('.portfolio-filter-btn').removeClass('active');
    $(this).addClass('active');

    if (filterValue === 'all') {
      $('.portfolio-item').fadeOut(250, function () {
        $(this).fadeIn(450);
      });
    } else {
      $('.portfolio-item').each(function () {
        var categories = $(this).attr('data-category');
        if (categories && categories.includes(filterValue)) {
          $(this).fadeIn(450);
        } else {
          $(this).fadeOut(250);
        }
      });
    }
  });

  /* ──────────────────────────────────────────────────────────────
     11. Consultation Form Submission with Glass Alert
     ────────────────────────────────────────────────────────────── */
  $('#heroConsultationForm, #mainConsultationForm').on('submit', function (e) {
    e.preventDefault();
    var form      = $(this);
    var submitBtn = form.find('button[type="submit"]');
    var origHtml  = submitBtn.html();

    submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i> Submitting...').prop('disabled', true);

    setTimeout(function () {
      submitBtn.html(origHtml).prop('disabled', false);
      form[0].reset();
      window.showGlassAlert('Thank You! Your consultation request has been received. Our team will contact you within 24 hours.', 'success');
    }, 1200);
  });

  /* ──────────────────────────────────────────────────────────────
     12. Scroll-Reveal: Intersection Observer
     ────────────────────────────────────────────────────────────── */
  if ('IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.10, rootMargin: '0px 0px -20px 0px' }
    );
    document.querySelectorAll('[class*="reveal"]').forEach(function (el) {
      revealObserver.observe(el);
    });
  } else {
    document.querySelectorAll('[class*="reveal"]').forEach(function (el) {
      el.classList.add('visible');
    });
  }

  /* ──────────────────────────────────────────────────────────────
     13. Lightbox Modal for Portfolio Image Zoom
     ────────────────────────────────────────────────────────────── */
  $(document).on('click', '.portfolio-zoom-icon', function (e) {
    e.preventDefault();
    var imgSrc   = $(this).attr('data-img');
    var imgTitle = $(this).attr('data-title');

    var lightboxHtml = `
      <div class="modal fade" id="portfolioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content" style="background: #090b10; border: 1px solid #c9a84c; border-radius: 18px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
              <h5 class="modal-title" style="font-family: 'Cormorant Garamond', serif; color: #e8c97d; font-size: 1.15rem;">${imgTitle}</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
              <img src="${imgSrc}" class="img-fluid rounded-3" alt="${imgTitle}" style="width:100%; max-height: 78vh; object-fit: contain;">
            </div>
          </div>
        </div>
      </div>
    `;

    $('#portfolioModal').remove();
    $('body').append(lightboxHtml);
    var lightboxModal = new bootstrap.Modal(document.getElementById('portfolioModal'));
    lightboxModal.show();
  });

  /* ──────────────────────────────────────────────────────────────
     14. QR Code Generator & Modal Logic
     ────────────────────────────────────────────────────────────── */
  function initFooterQrCode() {
    var qrContainer = document.getElementById('footerQrContainer');
    if (!qrContainer) return;
    var targetUrl = (window.location.protocol.indexOf('http') === 0)
      ? window.location.href
      : 'https://dreamimagine.in/';

    if (typeof QRCode !== 'undefined') {
      try {
        var tempDiv = document.createElement('div');
        new QRCode(tempDiv, {
          text: targetUrl, width: 110, height: 110,
          colorDark: '#0f172a', colorLight: '#ffffff',
          correctLevel: QRCode.CorrectLevel.H
        });
        setTimeout(function () {
          var rendered = tempDiv.querySelector('img') || tempDiv.querySelector('canvas');
          if (rendered) {
            rendered.className = 'footer-qr-img';
            rendered.alt = 'Scan QR Code to open website';
            var existingImg = qrContainer.querySelector('.footer-qr-img');
            if (existingImg) { qrContainer.replaceChild(rendered, existingImg); }
          }
        }, 80);
      } catch (e) { console.log('QR note:', e); }
    }
  }

  initFooterQrCode();

  $(document).on('click', '.footer-qr-wrapper, .open-qr-modal-trigger', function (e) {
    e.preventDefault();
    var siteUrl = (window.location.protocol.indexOf('http') === 0)
      ? window.location.href
      : 'https://dreamimagine.in/';

    var qrModalHtml = `
      <div class="modal fade" id="qrCodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content" style="background: #0b0e14; border: 1px solid #c9a84c; border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
              <h5 class="modal-title d-flex align-items-center gap-2" style="font-family: 'Cormorant Garamond', serif; color: #e8c97d; font-size: 1.35rem;">
                <i class="fas fa-qrcode text-gold"></i> Scan Website QR Code
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
              <div class="d-inline-block p-3 rounded-4 mb-3" style="background: #ffffff;">
                <div id="modalQrCodeContainer"></div>
              </div>
              <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                <a href="${siteUrl}" target="_blank" class="btn-gold py-2 px-4 style-xs" style="font-size: 0.82rem;">
                  <i class="fas fa-external-link-alt me-1"></i> Visit Website
                </a>
                <button type="button" class="btn-dark-sm py-2 px-3 style-xs copy-site-link-btn" data-url="${siteUrl}" style="font-size: 0.82rem;">
                  <i class="fas fa-copy me-1"></i> Copy Link
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;

    $('#qrCodeModal').remove();
    $('body').append(qrModalHtml);
    var modalContainer = document.getElementById('modalQrCodeContainer');
    if (typeof QRCode !== 'undefined') {
      new QRCode(modalContainer, {
        text: siteUrl, width: 220, height: 220,
        colorDark: '#0f172a', colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
      });
    } else {
      modalContainer.innerHTML = '<img src="assets/images/qr-code.png" alt="Scan QR Code" style="width: 220px; height: 220px;">';
    }
    var qrModal = new bootstrap.Modal(document.getElementById('qrCodeModal'));
    qrModal.show();
  });

  $(document).on('click', '.copy-site-link-btn', function () {
    var url = $(this).attr('data-url');
    if (navigator.clipboard) {
      navigator.clipboard.writeText(url).then(function () {
        $('.copy-site-link-btn').html('<i class="fas fa-check me-1"></i> Copied!');
        setTimeout(function () {
          $('.copy-site-link-btn').html('<i class="fas fa-copy me-1"></i> Copy Link');
        }, 2000);
      });
    }
  });

  /* ──────────────────────────────────────────────────────────────
     15. Testimonial Carousel
     ────────────────────────────────────────────────────────────── */
  (function () {
    var track    = document.getElementById('testiTrack');
    var dots     = document.querySelectorAll('.testi-dot');
    var btnPrev  = document.getElementById('testiBtnPrev');
    var btnNext  = document.getElementById('testiBtnNext');

    if (!track || !dots.length) return;

    var totalSlides  = track.children.length;
    var currentIndex = 0;
    var autoPlayTimer;
    var touchStartX  = 0;
    var touchEndX    = 0;

    function goToSlide(index) {
      // Clamp index
      if (index < 0) index = totalSlides - 1;
      if (index >= totalSlides) index = 0;
      currentIndex = index;

      // Slide track
      track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

      // Update dots
      dots.forEach(function (dot, i) {
        dot.classList.toggle('active', i === currentIndex);
      });
    }

    function nextSlide() { goToSlide(currentIndex + 1); }
    function prevSlide() { goToSlide(currentIndex - 1); }

    // Nav buttons
    if (btnNext) btnNext.addEventListener('click', function () { nextSlide(); resetAutoPlay(); });
    if (btnPrev) btnPrev.addEventListener('click', function () { prevSlide(); resetAutoPlay(); });

    // Dot clicks
    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var idx = parseInt(this.getAttribute('data-index'), 10);
        goToSlide(idx);
        resetAutoPlay();
      });
    });

    // Auto-play
    function startAutoPlay() {
      autoPlayTimer = setInterval(nextSlide, 5000);
    }
    function stopAutoPlay() {
      clearInterval(autoPlayTimer);
    }
    function resetAutoPlay() {
      stopAutoPlay();
      startAutoPlay();
    }

    startAutoPlay();

    // Pause on hover or focus
    var carousel = document.getElementById('testiCarousel');
    if (carousel) {
      carousel.addEventListener('mouseenter', stopAutoPlay);
      carousel.addEventListener('mouseleave', startAutoPlay);
      carousel.addEventListener('focusin',    stopAutoPlay);
      carousel.addEventListener('focusout',   startAutoPlay);
    }

    // Touch / swipe support
    if (carousel) {
      carousel.addEventListener('touchstart', function (e) {
        touchStartX = e.changedTouches[0].clientX;
      }, { passive: true });

      carousel.addEventListener('touchend', function (e) {
        touchEndX = e.changedTouches[0].clientX;
        var delta = touchStartX - touchEndX;
        if (Math.abs(delta) > 50) {
          if (delta > 0) { nextSlide(); } else { prevSlide(); }
          resetAutoPlay();
        }
      }, { passive: true });
    }

    // Keyboard arrow navigation when section is in view
    document.addEventListener('keydown', function (e) {
      var section = document.getElementById('testimonials');
      if (!section) return;
      var rect = section.getBoundingClientRect();
      var inView = rect.top < window.innerHeight && rect.bottom > 0;
      if (!inView) return;

      if (e.key === 'ArrowRight') { nextSlide(); resetAutoPlay(); }
      if (e.key === 'ArrowLeft')  { prevSlide(); resetAutoPlay(); }
    });
  }());

}); // end document.ready
