/**
 * main.js — Desa Plaosan
 * Vanilla JS: navbar, drawer, scroll, animation, counter, form
 */

document.addEventListener('DOMContentLoaded', function () {

  /* ===== INIT LUCIDE ICONS ===== */
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  /* ===== 1. STICKY NAVBAR ===== */
  var navbar = document.getElementById('navbar');

  function handleNavScroll() {
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', handleNavScroll, { passive: true });

  /* ===== 2. HAMBURGER / DRAWER ===== */
  var hamburger = document.getElementById('hamburger');
  var drawer = document.getElementById('mobileDrawer');
  var overlay = document.getElementById('drawerOverlay');
  var closeBtn = document.getElementById('closeDrawer');
  var drawerLinks = document.querySelectorAll('.drawer-link');

  function openDrawer() {
    drawer.classList.add('open');
    overlay.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    drawer.classList.remove('open');
    overlay.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (hamburger) {
    hamburger.addEventListener('click', openDrawer);
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', closeDrawer);
  }

  if (overlay) {
    overlay.addEventListener('click', closeDrawer);
  }

  drawerLinks.forEach(function (link) {
    link.addEventListener('click', closeDrawer);
  });

  /* ===== 3. SMOOTH SCROLL ===== */
  var allNavLinks = document.querySelectorAll(
    '.nav-link, .drawer-link, .logo, .hero-actions a[href^="#"]'
  );

  allNavLinks.forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var href = this.getAttribute('href');
      if (!href || href.charAt(0) !== '#') return;

      var target = document.querySelector(href);
      if (!target) return;

      e.preventDefault();

      var offset = navbar ? navbar.offsetHeight : 80;
      var targetPos = target.getBoundingClientRect().top + window.pageYOffset - offset;

      window.scrollTo({
        top: targetPos,
        behavior: 'smooth'
      });
    });
  });

  /* ===== 4. INTERSECTION OBSERVER — FADE IN ===== */
  var fadeElements = document.querySelectorAll('.fade-in');

  if ('IntersectionObserver' in window) {
    var fadeObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15 }
    );

    fadeElements.forEach(function (el) {
      fadeObserver.observe(el);
    });
  } else {
    // Fallback: show all
    fadeElements.forEach(function (el) {
      el.classList.add('visible');
    });
  }

  /* ===== 5. COUNTER ANIMASI STATISTIK ===== */
  var statNumbers = document.querySelectorAll('.stat-number');
  var countersInitialized = false;

  function easeOutQuad(t) {
    return t * (2 - t);
  }

  function animateCounter(el, target, duration) {
    var start = 0;
    var startTime = null;

    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      var elapsed = timestamp - startTime;
      var progress = Math.min(elapsed / duration, 1);
      var easedProgress = easeOutQuad(progress);
      var current = Math.round(easedProgress * target);
      el.textContent = current;

      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = target;
      }
    }

    requestAnimationFrame(step);
  }

  var counterObserver = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting && !countersInitialized) {
          countersInitialized = true;

          // Check prefers-reduced-motion
          var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

          statNumbers.forEach(function (el) {
            var target = parseInt(el.getAttribute('data-target'), 10);
            if (prefersReducedMotion) {
              el.textContent = target;
            } else {
              animateCounter(el, target, 2000);
            }
          });

          counterObserver.disconnect();
        }
      });
    },
    { threshold: 0.3 }
  );

  if (statNumbers.length > 0) {
    counterObserver.observe(statNumbers[0].closest('.stats-grid') || statNumbers[0]);
  }

  /* ===== 6. ACTIVE NAV HIGHLIGHT ===== */
  var navLinks = document.querySelectorAll('.nav-link');
  var sections = [];

  navLinks.forEach(function (link) {
    var href = link.getAttribute('href');
    if (href && href.charAt(0) === '#') {
      var section = document.querySelector(href);
      if (section) {
        sections.push({ id: href, el: section, link: link });
      }
    }
  });

  function updateActiveNav() {
    var scrollPos = window.pageYOffset + 120;
    var currentId = null;

    sections.forEach(function (item) {
      var top = item.el.offsetTop;
      var bottom = top + item.el.offsetHeight;

      if (scrollPos >= top && scrollPos < bottom) {
        currentId = item.id;
      }
    });

    if (currentId === null && sections.length > 0) {
      currentId = sections[0].id;
    }

    navLinks.forEach(function (link) {
      link.classList.remove('active');
      if (link.getAttribute('href') === currentId) {
        link.classList.add('active');
      }
    });
  }

  window.addEventListener('scroll', updateActiveNav, { passive: true });
  updateActiveNav();

  /* ===== 7. FORM VALIDASI ===== */
  var form = document.getElementById('pengaduanForm');
  if (form) {
    var fields = {
      nama: { el: document.getElementById('nama'), error: document.getElementById('err-nama') },
      nohp: { el: document.getElementById('nohp'), error: document.getElementById('err-nohp') },
      kategori: { el: document.getElementById('kategori'), error: document.getElementById('err-kategori') },
      isi: { el: document.getElementById('isi'), error: document.getElementById('err-isi') }
    };

    function validateField(name) {
      var field = fields[name];
      if (!field || !field.el) return true;

      var value = field.el.value.trim();

      if (!value) {
        field.el.classList.add('error');
        if (field.error) field.error.classList.add('show');
        return false;
      }

      field.el.classList.remove('error');
      if (field.error) field.error.classList.remove('show');
      return true;
    }

    // Real-time validation on blur
    Object.keys(fields).forEach(function (key) {
      var field = fields[key];
      if (field && field.el) {
        field.el.addEventListener('blur', function () {
          validateField(key);
        });
        field.el.addEventListener('input', function () {
          if (field.el.classList.contains('error')) {
            validateField(key);
          }
        });
      }
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var isValid = true;
      Object.keys(fields).forEach(function (key) {
        if (!validateField(key)) {
          isValid = false;
        }
      });

      if (isValid) {
        // Show success alert
        var alertEl = document.getElementById('alertSuccess');
        if (alertEl) {
          if (typeof lucide !== 'undefined') {
            lucide.createIcons();
          }
          alertEl.hidden = false;
          alertEl.style.display = 'flex';
        }

        // Reset form
        form.reset();
        Object.keys(fields).forEach(function (key) {
          var field = fields[key];
          if (field && field.el) {
            field.el.classList.remove('error');
          }
          if (field && field.error) {
            field.error.classList.remove('show');
          }
        });
      }
    });
  }

  /* ===== 8. ALERT CLOSE ===== */
  var alertClose = document.getElementById('alertClose');
  var alertEl = document.getElementById('alertSuccess');

  if (alertClose && alertEl) {
    alertClose.addEventListener('click', function () {
      alertEl.hidden = true;
      alertEl.style.display = 'none';
    });
  }

});
