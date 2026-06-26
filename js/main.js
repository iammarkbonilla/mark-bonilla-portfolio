/**
 * ============================================
 * MARK BONILLA - Portfolio
 * Vanilla JS - Animations, Interactions, Effects
 * ============================================
 */

(function () {
  'use strict';

  // ─── LOADER ───────────────────────────────────────
  const loader = document.getElementById('loader');
  window.addEventListener('load', function () {
    setTimeout(function () {
      if (loader) loader.classList.add('hidden');
    }, 600);
  });

  // ─── NAVIGATION ───────────────────────────────────
  const navbar = document.getElementById('navbar');
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  // Scroll effect
  let lastScrollY = 0;
  function handleNavScroll() {
    const scrollY = window.scrollY;
    if (navbar) {
      if (scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }
    lastScrollY = scrollY;
  }
  window.addEventListener('scroll', handleNavScroll, { passive: true });

  // Mobile toggle
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      navToggle.classList.toggle('active');
      navLinks.classList.toggle('open');
    });

    // Close menu on link click
    navLinks.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        navToggle.classList.remove('active');
        navLinks.classList.remove('open');
      });
    });
  }

  // ─── HERO PARTICLES ───────────────────────────────
  const heroParticles = document.getElementById('heroParticles');

  function createParticles() {
    if (!heroParticles) return;

    var particleCount = 30;
    // Reduce particles on mobile
    if (window.innerWidth < 768) {
      particleCount = 15;
    }

    for (var i = 0; i < particleCount; i++) {
      var particle = document.createElement('div');
      particle.classList.add('particle');

      var size = Math.random() * 4 + 2;
      var left = Math.random() * 100;
      var delay = Math.random() * 8;
      var duration = Math.random() * 6 + 6;
      var opacity = Math.random() * 0.3 + 0.1;

      // Alternate between accent colors
      var colors = [
        'rgba(108, 92, 231, ' + opacity + ')',
        'rgba(0, 206, 201, ' + opacity + ')',
        'rgba(162, 155, 254, ' + opacity + ')'
      ];
      var color = colors[Math.floor(Math.random() * colors.length)];

      particle.style.cssText =
        'width:' + size + 'px;' +
        'height:' + size + 'px;' +
        'left:' + left + '%;' +
        'bottom:-10px;' +
        'background:' + color + ';' +
        'animation-delay:' + delay + 's;' +
        'animation-duration:' + duration + 's;';

      heroParticles.appendChild(particle);
    }
  }

  createParticles();

  // ─── COUNTER ANIMATION ────────────────────────────
  function animateCounters() {
    var counters = document.querySelectorAll('[data-count]');
    counters.forEach(function (counter) {
      if (counter.dataset.animated) return;

      var rect = counter.getBoundingClientRect();
      if (rect.top < window.innerHeight && rect.bottom > 0) {
        counter.dataset.animated = 'true';
        var target = parseInt(counter.dataset.count, 10);
        var current = 0;
        var increment = target / 60;
        var duration = 1500;
        var stepTime = duration / 60;

        function step() {
          current += increment;
          if (current >= target) {
            counter.textContent = target + '+';
            return;
          }
          counter.textContent = Math.floor(current) + '+';
          requestAnimationFrame(step);
        }

        setTimeout(step, 1200); // delay to sync with hero animation
      }
    });
  }

  window.addEventListener('scroll', animateCounters, { passive: true });
  // Also run on load for visible elements
  setTimeout(animateCounters, 200);

  // ─── SCROLL REVEAL ────────────────────────────────
  function revealOnScroll() {
    var reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
    var windowHeight = window.innerHeight;

    reveals.forEach(function (el) {
      var rect = el.getBoundingClientRect();
      var revealPoint = 80;

      if (rect.top < windowHeight - revealPoint) {
        el.classList.add('visible');
      }
    });
  }

  window.addEventListener('scroll', revealOnScroll, { passive: true });
  // Initial check
  setTimeout(revealOnScroll, 100);

  // ─── BACK TO TOP ──────────────────────────────────
  var backToTop = document.getElementById('backToTop');

  function handleBackToTop() {
    if (!backToTop) return;
    if (window.scrollY > 500) {
      backToTop.classList.add('visible');
    } else {
      backToTop.classList.remove('visible');
    }
  }

  window.addEventListener('scroll', handleBackToTop, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // ─── CURSOR GLOW (desktop only) ───────────────────
  var cursorGlow = document.getElementById('cursorGlow');

  if (cursorGlow && window.innerWidth > 1024) {
    document.addEventListener('mousemove', function (e) {
      cursorGlow.style.left = e.clientX + 'px';
      cursorGlow.style.top = e.clientY + 'px';
    });
  } else if (cursorGlow) {
    cursorGlow.style.display = 'none';
  }

  // ─── PORTFOLIO FILTER ─────────────────────────────
  var filterBtns = document.querySelectorAll('.filter-btn');
  var projectCards = document.querySelectorAll('.project-card');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      // Update active button
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      var filter = btn.dataset.filter;

      projectCards.forEach(function (card) {
        if (filter === 'all' || card.dataset.category === filter) {
          card.style.display = '';
          // Re-trigger animation
          card.classList.remove('visible');
          setTimeout(function () {
            card.classList.add('visible');
          }, 50);
        } else {
          card.style.display = 'none';
        }
      });
    });
  });

  // ─── SMOOTH SCROLL FOR ANCHOR LINKS ───────────────
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var targetId = this.getAttribute('href');
      if (targetId === '#') return;

      var target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        var navHeight = navbar ? navbar.offsetHeight : 72;
        var targetPosition = target.getBoundingClientRect().top + window.scrollY - navHeight;
        window.scrollTo({ top: targetPosition, behavior: 'smooth' });
      }
    });
  });

  // ─── CONTACT FORM (client-side validation) ────────
  var contactForm = document.getElementById('contactForm');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      var nameInput = document.getElementById('name');
      var emailInput = document.getElementById('email');
      var messageInput = document.getElementById('message');

      // Basic client-side validation
      if (!nameInput.value.trim() || !emailInput.value.trim() || !messageInput.value.trim()) {
        e.preventDefault();
        // Highlight empty required fields
        [nameInput, emailInput, messageInput].forEach(function (input) {
          if (!input.value.trim()) {
            input.style.borderColor = 'var(--color-danger)';
            input.addEventListener('input', function handler() {
              input.style.borderColor = '';
              input.removeEventListener('input', handler);
            });
          }
        });
      }
    });
  }

  // ─── TYPING EFFECT (for hero if needed) ───────────
  function typeWriter(element, text, speed) {
    if (!element) return;
    var i = 0;
    element.textContent = '';
    function type() {
      if (i < text.length) {
        element.textContent += text.charAt(i);
        i++;
        setTimeout(type, speed);
      }
    }
    type();
  }

  // ─── MAGNETIC BUTTONS ─────────────────────────────
  // Subtle magnetic effect on CTA buttons
  if (window.innerWidth > 1024) {
    document.querySelectorAll('.btn-primary, .btn-outline').forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var rect = btn.getBoundingClientRect();
        var x = e.clientX - rect.left - rect.width / 2;
        var y = e.clientY - rect.top - rect.height / 2;
        btn.style.transform = 'translate(' + (x * 0.15) + 'px, ' + (y * 0.15) + 'px)';
      });

      btn.addEventListener('mouseleave', function () {
        btn.style.transform = '';
      });
    });
  }

  // ─── PARALLAX (subtle on hero elements) ───────────
  var heroContent = document.querySelector('.hero-content');

  if (heroContent && window.innerWidth > 768) {
    window.addEventListener('scroll', function () {
      var scrollY = window.scrollY;
      if (scrollY < window.innerHeight) {
        heroContent.style.transform = 'translateY(' + (scrollY * 0.2) + 'px)';
        heroContent.style.opacity = 1 - (scrollY / (window.innerHeight * 0.8));
      }
    }, { passive: true });
  }

  // ─── KEYBOARD NAVIGATION ──────────────────────────
  document.addEventListener('keydown', function (e) {
    // ESC closes mobile menu
    if (e.key === 'Escape' && navLinks && navLinks.classList.contains('open')) {
      navToggle.classList.remove('active');
      navLinks.classList.remove('open');
    }
  });

  // ─── RESIZE HANDLER ───────────────────────────────
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      // Close mobile menu on resize to desktop
      if (window.innerWidth > 768 && navLinks && navToggle) {
        navToggle.classList.remove('active');
        navLinks.classList.remove('open');
      }
      // Show/hide cursor glow
      if (cursorGlow) {
        cursorGlow.style.display = window.innerWidth > 1024 ? '' : 'none';
      }
    }, 250);
  });

})();
