const reveals = document.querySelectorAll('.reveal');
const header = document.querySelector('.header');
const menuToggle = document.getElementById('menuToggle');
const nav = document.getElementById('nav');
const navLinks = document.querySelectorAll('.nav a');

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add('active');
      revealObserver.unobserve(entry.target);
    }
  });
}, {
  threshold: 0.15
});

reveals.forEach((item) => {
  revealObserver.observe(item);
});

window.addEventListener('scroll', () => {
  if (window.scrollY > 30) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
});

if (menuToggle && nav) {
  menuToggle.addEventListener('click', () => {
    nav.classList.toggle('active');
    document.body.classList.toggle('menu-open');
  });

  navLinks.forEach((link) => {
    link.addEventListener('click', () => {
      nav.classList.remove('active');
      document.body.classList.remove('menu-open');
    });
  });
}



const filterButtons = document.querySelectorAll('.filter-btn');
const portfolioCards = document.querySelectorAll('.portfolio-card');

filterButtons.forEach((button) => {
  button.addEventListener('click', () => {
    const filter = button.getAttribute('data-filter');

    filterButtons.forEach((btn) => btn.classList.remove('active'));
    button.classList.add('active');

    portfolioCards.forEach((card) => {
      const category = card.getAttribute('data-category');

      if (filter === 'all' || category === filter) {
        card.classList.remove('hide');
      } else {
        card.classList.add('hide');
      }
    });
  });
});

const lightbox = document.getElementById('lightbox');
const lightboxImage = document.getElementById('lightboxImage');
const lightboxClose = document.getElementById('lightboxClose');
const lightboxPrev = document.getElementById('lightboxPrev');
const lightboxNext = document.getElementById('lightboxNext');

const galleryItems = Array.from(document.querySelectorAll('.portfolio-gallery .portfolio-card'));
let currentIndex = 0;

function getVisibleItems() {
  return galleryItems.filter(item => !item.classList.contains('hide'));
}

function openLightboxByElement(element) {
  const visibleItems = getVisibleItems();
  currentIndex = visibleItems.indexOf(element);

  const imageSrc = element.getAttribute('href');
  const imageAlt = element.querySelector('img')?.getAttribute('alt') || 'Projeto';

  lightboxImage.src = imageSrc;
  lightboxImage.alt = imageAlt;
  lightbox.classList.add('active');
  document.body.style.overflow = 'hidden';
}

function showImageByIndex(index) {
  const visibleItems = getVisibleItems();
  if (!visibleItems.length) return;

  if (index < 0) index = visibleItems.length - 1;
  if (index >= visibleItems.length) index = 0;

  currentIndex = index;

  const item = visibleItems[currentIndex];
  lightboxImage.src = item.getAttribute('href');
  lightboxImage.alt = item.querySelector('img')?.getAttribute('alt') || 'Projeto';
}

galleryItems.forEach((item) => {
  item.addEventListener('click', (e) => {
    e.preventDefault();
    openLightboxByElement(item);
  });
});

if (lightboxClose) {
  lightboxClose.addEventListener('click', () => {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
  });
}

if (lightbox) {
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) {
      lightbox.classList.remove('active');
      document.body.style.overflow = '';
    }
  });
}

if (lightboxPrev) {
  lightboxPrev.addEventListener('click', () => {
    showImageByIndex(currentIndex - 1);
  });
}

if (lightboxNext) {
  lightboxNext.addEventListener('click', () => {
    showImageByIndex(currentIndex + 1);
  });
}

document.addEventListener('keydown', (e) => {
  if (!lightbox.classList.contains('active')) return;

  if (e.key === 'Escape') {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (e.key === 'ArrowLeft') {
    showImageByIndex(currentIndex - 1);
  }

  if (e.key === 'ArrowRight') {
    showImageByIndex(currentIndex + 1);
  }
});