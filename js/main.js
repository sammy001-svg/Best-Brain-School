/* Best Brains Academy — shared site behaviour */

document.addEventListener('DOMContentLoaded', function () {

  /* ---------- Mobile navigation ---------- */
  var nav = document.querySelector('.main-nav');
  var toggle = document.querySelector('.nav-toggle');
  var closeBtn = document.querySelector('.nav-close');

  // Create backdrop overlay — insert BEFORE the nav so nav always renders on top
  var backdrop = document.createElement('div');
  backdrop.className = 'nav-backdrop';
  // Apply styles inline to avoid CSS stacking context / backdrop-filter bugs on mobile
  backdrop.style.cssText = [
    'position:fixed', 'inset:0', 'z-index:190',
    'background:rgba(51,32,63,0.55)',
    'opacity:0', 'pointer-events:none',
    'transition:opacity .36s ease', 'display:none'
  ].join(';');
  if (nav && nav.parentNode) {
    nav.parentNode.insertBefore(backdrop, nav); // insert before nav, not after
  } else {
    document.body.appendChild(backdrop);
  }

  function openNav() {
    if (!nav) return;
    backdrop.style.display = 'block';
    requestAnimationFrame(function () { backdrop.style.opacity = '1'; backdrop.style.pointerEvents = 'all'; });
    nav.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeNav() {
    if (!nav) return;
    backdrop.style.opacity = '0';
    backdrop.style.pointerEvents = 'none';
    nav.classList.remove('open');
    document.body.style.overflow = '';
    // hide backdrop after transition ends
    setTimeout(function () { backdrop.style.display = 'none'; }, 370);
  }

  if (toggle) toggle.addEventListener('click', openNav);
  if (closeBtn) closeBtn.addEventListener('click', closeNav);
  backdrop.addEventListener('click', closeNav);

  // Close nav on Escape key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav && nav.classList.contains('open')) closeNav();
  });

  // Swipe left to close mobile nav
  var touchStartX = 0;
  if (nav) {
    nav.addEventListener('touchstart', function (e) { touchStartX = e.touches[0].clientX; }, { passive: true });
    nav.addEventListener('touchend', function (e) {
      var dx = e.changedTouches[0].clientX - touchStartX;
      if (dx > 60) closeNav(); // swipe right-to-left to close
    }, { passive: true });
  }

  // On mobile, tapping a parent item with a dropdown expands it instead of navigating
  document.querySelectorAll('.main-nav > ul > li').forEach(function (li) {
    var link = li.querySelector(':scope > a');
    var sub = li.querySelector(':scope > .dropdown');
    if (link && sub) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth <= 920) {
          e.preventDefault();
          // Close other open sub-menus first
          document.querySelectorAll('.main-nav > ul > li.open-sub').forEach(function (other) {
            if (other !== li) other.classList.remove('open-sub');
          });
          li.classList.toggle('open-sub');
        }
      });
    }
  });

  /* ---------- Hero slider ---------- */
  var slides = document.querySelectorAll('.hero-slide');
  var dotsWrap = document.querySelector('.hero-dots');
  if (slides.length > 1 && dotsWrap) {
    var current = 0;
    var timer;

    slides.forEach(function (_, i) {
      var b = document.createElement('button');
      b.setAttribute('aria-label', 'Slide ' + (i + 1));
      if (i === 0) b.classList.add('active');
      b.addEventListener('click', function () { show(i); restart(); });
      dotsWrap.appendChild(b);
    });
    var dots = dotsWrap.querySelectorAll('button');

    function show(i) {
      slides[current].classList.remove('active');
      dots[current].classList.remove('active');
      current = i;
      slides[current].classList.add('active');
      dots[current].classList.add('active');
    }
    function next() { show((current + 1) % slides.length); }
    function restart() { clearInterval(timer); timer = setInterval(next, 6500); }
    restart();
  }

  /* ---------- Reveal on scroll ---------- */
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('visible'); });
  }

  /* ---------- Animated counters ---------- */
  var counters = document.querySelectorAll('[data-count]');
  if ('IntersectionObserver' in window && counters.length) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        cio.unobserve(el);
        var target = parseInt(el.getAttribute('data-count'), 10);
        var suffix = el.getAttribute('data-suffix') || '';
        var start = null;
        var dur = 1800;
        function step(ts) {
          if (!start) start = ts;
          var p = Math.min((ts - start) / dur, 1);
          el.textContent = Math.floor(p * target) + (p === 1 ? suffix : '');
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.4 });
    counters.forEach(function (el) { cio.observe(el); });
  }

  /* ---------- Gallery lightbox ---------- */
  var lightbox = document.querySelector('.lightbox');
  if (lightbox) {
    var lbImg = lightbox.querySelector('img');
    document.querySelectorAll('.gallery-item').forEach(function (item) {
      item.addEventListener('click', function () {
        var img = item.querySelector('img');
        lbImg.src = img.src;
        lbImg.alt = img.alt || '';
        lightbox.classList.add('open');
      });
    });
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox || e.target.classList.contains('close')) {
        lightbox.classList.remove('open');
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') lightbox.classList.remove('open');
    });
  }

  /* ---------- Contact / admissions form (demo handler) ---------- */
  document.querySelectorAll('form[data-demo]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var note = form.querySelector('.form-note');
      if (note) {
        note.textContent = 'Thank you! Your message has been received. We will get back to you shortly.';
        note.style.color = '#4A2E60';
      }
      form.reset();
    });
  });

  /* ---------- Footer year ---------- */
  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });
});
