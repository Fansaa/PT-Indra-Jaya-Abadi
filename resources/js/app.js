import './bootstrap';

/* ===========================
   NAVBAR SCROLL EFFECT
   =========================== */
const navbar = document.querySelector('.navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('navbar--scrolled', window.scrollY > 50);
  });
}

/* ===========================
   MOBILE MENU
   =========================== */
const toggle = document.querySelector('.navbar__toggle');
const mobileMenu = document.querySelector('.navbar__mobile-menu');
if (toggle && mobileMenu) {
  toggle.addEventListener('click', () => {
    toggle.classList.toggle('navbar__toggle--active');
    mobileMenu.classList.toggle('navbar__mobile-menu--active');
    document.body.style.overflow = mobileMenu.classList.contains('navbar__mobile-menu--active') ? 'hidden' : '';
  });
  document.querySelectorAll('.navbar__mobile-link').forEach(link => {
    link.addEventListener('click', () => {
      toggle.classList.remove('navbar__toggle--active');
      mobileMenu.classList.remove('navbar__mobile-menu--active');
      document.body.style.overflow = '';
    });
  });
}

/* ===========================
   SCROLL REVEAL (Intersection Observer)
   =========================== */
const revealElements = document.querySelectorAll('.reveal');
const staggerElements = document.querySelectorAll('.stagger');

const observerOptions = { threshold: 0.15, rootMargin: '0px 0px -50px 0px' };

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('reveal--visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, observerOptions);

const staggerObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('stagger--visible');
      staggerObserver.unobserve(entry.target);
    }
  });
}, observerOptions);

revealElements.forEach(el => revealObserver.observe(el));
staggerElements.forEach(el => staggerObserver.observe(el));

/* ===========================
   ANIMATED COUNTERS
   =========================== */
const counters = document.querySelectorAll('[data-counter]');
let countersAnimated = false;

function animateCounters() {
  if (countersAnimated) return;
  countersAnimated = true;

  counters.forEach(counter => {
    const target = parseInt(counter.dataset.counter, 10);
    const suffix = counter.dataset.suffix || '';
    const duration = 2000;
    const startTime = performance.now();

    function update(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
      const current = Math.floor(eased * target);
      counter.textContent = current + suffix;

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        counter.textContent = target + suffix;
      }
    }

    requestAnimationFrame(update);
  });
}

const counterSection = document.querySelector('.counters');
if (counterSection) {
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounters();
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });
  counterObserver.observe(counterSection);
}

/* ===========================
   LIGHTBOX
   =========================== */
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const lightboxClose = document.getElementById('lightbox-close');

document.querySelectorAll('[data-lightbox]').forEach(item => {
  item.addEventListener('click', () => {
    const src = item.querySelector('img')?.src || item.src;
    if (lightbox && lightboxImg && src) {
      lightboxImg.src = src;
      lightbox.classList.add('lightbox--active');
      document.body.style.overflow = 'hidden';
    }
  });
});

if (lightboxClose) {
  lightboxClose.addEventListener('click', closeLightbox);
}
if (lightbox) {
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
  });
}

function closeLightbox() {
  if (lightbox) {
    lightbox.classList.remove('lightbox--active');
    document.body.style.overflow = '';
  }
}

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeLightbox();
});

/* ===========================
   BACK TO TOP
   =========================== */
const backToTop = document.querySelector('.back-to-top');
if (backToTop) {
  window.addEventListener('scroll', () => {
    backToTop.classList.toggle('back-to-top--visible', window.scrollY > 500);
  });
  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/* ===========================
   SCOPE TABS (About page)
   =========================== */
document.querySelectorAll('.scope-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    const target = tab.dataset.tab;

    document.querySelectorAll('.scope-tab').forEach(t => t.classList.remove('scope-tab--active'));
    document.querySelectorAll('.scope-content').forEach(c => c.classList.remove('scope-content--active'));

    tab.classList.add('scope-tab--active');
    const content = document.getElementById(target);
    if (content) content.classList.add('scope-content--active');
  });
});

/* ===========================
   FORM VALIDATION
   =========================== */
const contactForm = document.getElementById('contact-form');
if (contactForm) {
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const name = document.getElementById('name');
    const phone = document.getElementById('phone');
    const email = document.getElementById('email');
    const message = document.getElementById('message');
    let valid = true;

    [name, phone, email, message].forEach(field => {
      if (field && !field.value.trim()) {
        field.style.borderColor = '#e74c3c';
        valid = false;
      } else if (field) {
        field.style.borderColor = '';
      }
    });

    if (valid) {
      const btn = contactForm.querySelector('button[type="submit"]');
      if (btn) {
        btn.textContent = '✓ Pesan Terkirim!';
        btn.style.background = '#27ae60';
        setTimeout(() => {
          btn.textContent = 'SUBMIT →';
          btn.style.background = '';
          contactForm.reset();
        }, 3000);
      }
    }
  });
}
