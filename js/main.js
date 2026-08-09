/**
 * Dream Imagine Interior & Furniture - Interactive JavaScript & jQuery Logic
 */

$(document).ready(function () {
  'use strict';

  // 1. Highlight Active Page Link based on current URL
  var currentPath = window.location.pathname.split('/').pop() || 'index.html';
  $('.navbar-nav .nav-link').each(function () {
    var href = $(this).attr('href');
    if (href === currentPath) {
      $('.navbar-nav .nav-link').removeClass('active');
      $(this).addClass('active');
    }
  });

  // 2. Sticky Navbar Scroll Effect
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 50) {
      $('.main-navbar').addClass('scrolled');
    } else {
      $('.main-navbar').removeClass('scrolled');
    }
  });

  // 3. Smooth Scroll for internal hash links on same page
  $('a[href^="#"]').on('click', function (e) {
    var target = $(this.getAttribute('href'));
    if (target.length) {
      e.preventDefault();
      $('html, body').stop().animate(
        {
          scrollTop: target.offset().top - 75,
        },
        600
      );

      // Close mobile navbar if open
      if ($('.navbar-collapse').hasClass('show')) {
        $('.navbar-toggler').click();
      }
    }
  });

  // 4. Portfolio Category Filtering Logic
  $('.portfolio-filter-btn').on('click', function () {
    var filterValue = $(this).attr('data-filter');

    // Update active button
    $('.portfolio-filter-btn').removeClass('active');
    $(this).addClass('active');

    // Filter portfolio cards with animation
    if (filterValue === 'all') {
      $('.portfolio-item').fadeOut(200, function () {
        $(this).fadeIn(300);
      });
    } else {
      $('.portfolio-item').each(function () {
        var categories = $(this).attr('data-category');
        if (categories && categories.includes(filterValue)) {
          $(this).fadeIn(300);
        } else {
          $(this).fadeOut(200);
        }
      });
    }
  });

  // 5. Consultation Form Submission & Modal Alert Handling
  $('#heroConsultationForm, #mainConsultationForm').on('submit', function (e) {
    e.preventDefault();

    var form = $(this);
    var submitBtn = form.find('button[type="submit"]');
    var originalBtnText = submitBtn.html();

    // Show loading spinner on button
    submitBtn
      .html('<i class="fas fa-spinner fa-spin me-2"></i> Submitting...')
      .prop('disabled', true);

    setTimeout(function () {
      // Revert button text
      submitBtn.html(originalBtnText).prop('disabled', false);

      // Reset form
      form[0].reset();

      // Show Bootstrap Modal
      showSuccessAlert(
        'Thank You! Your 3D Interior Consultation Request Has Been Received.',
        'Our senior interior architect will contact you within 24 hours with a custom estimate & catalog.'
      );
    }, 1200);
  });

  // Helper Function for Toast / Alert Box
  function showSuccessAlert(title, text) {
    var alertHtml = `
      <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content" style="background: #0e1118; border: 1px solid #c9a84c; border-radius: 18px; color: #fff;">
            <div class="modal-body text-center p-5">
              <div class="mb-4" style="font-size: 3rem; color: #38ef7d;">
                <i class="fas fa-check-circle"></i>
              </div>
              <h4 class="mb-2" style="font-family: 'Cormorant Garamond', serif; color: #e8c97d; font-size: 1.4rem; line-height: 1.3;">${title}</h4>
              <p style="color: #8a95a8; font-size: 0.90rem; margin-bottom: 28px;">${text}</p>
              <button type="button" class="btn-gold px-5 py-3" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    `;

    // Remove existing modal if any
    $('#successModal').remove();
    $('body').append(alertHtml);

    var modal = new bootstrap.Modal(document.getElementById('successModal'));
    modal.show();
  }

  // 6. Lightbox Modal for Portfolio Image Zoom
  $(document).on('click', '.portfolio-zoom-icon', function (e) {
    e.preventDefault();
    var imgSrc = $(this).attr('data-img');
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

    var lightboxModal = new bootstrap.Modal(
      document.getElementById('portfolioModal')
    );
    lightboxModal.show();
  });

  // 7. Scroll-Reveal: Intersection Observer for .reveal elements
  if ('IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target); // fire once
          }
        });
      },
      {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px',
      }
    );

    document.querySelectorAll('.reveal').forEach(function (el) {
      revealObserver.observe(el);
    });
  } else {
    // Fallback: show all elements immediately in older browsers
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('visible');
    });
  }
});
