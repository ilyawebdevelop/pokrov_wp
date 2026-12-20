import * as flsFunctions from "./modules/functions.js";
import "./modules/jquery-3.7.1.min.js";
import { Fancybox } from "./modules/fancybox.esm.js";


flsFunctions.isWebp();

Fancybox.bind("[data-fancybox]", {
  closeButton: false,
});

// Import swiper
import Swiper, { Navigation, Pagination, Autoplay, Mousewheel, EffectFade, Thumbs, Scrollbar } from 'swiper';
Swiper.use([Navigation, Pagination, Autoplay, Mousewheel, EffectFade, Thumbs, Scrollbar]);

// Инициализация слайдера portfolio-slider
document.querySelectorAll('.portfolio-slider').forEach(n => {
  const mySwiperPortfolio = new Swiper(n, {
    slidesPerView: 2,
    spaceBetween: 24,
    speed: 600,
    autoplay: false,
    watchOverflow: false,
    navigation: {
      nextEl: n.closest('.swiperW')?.querySelector('.navArrowNext'),
      prevEl: n.closest('.swiperW')?.querySelector('.navArrowPrev'),
    },
    breakpoints: {
      320: {
        slidesPerView: 'auto',
        spaceBetween: 12,
      },
      992: {
        slidesPerView: 2,
        spaceBetween: 24,
      }
    }
  });
});

// Инициализация слайдера reviews-slider
document.querySelectorAll('.reviewsSlider').forEach(n => {
  const mySwiperReviews = new Swiper(n, {
    slidesPerView: 3,
    spaceBetween: 24,
    speed: 600,
    autoplay: false,
    navigation: {
      nextEl: n.closest('.swiperW')?.querySelector('.navArrowNext'),
      prevEl: n.closest('.swiperW')?.querySelector('.navArrowPrev'),
    },
    breakpoints: {
      320: {
        slidesPerView: 'auto',
        spaceBetween: 12,
      },
      576: {
        slidesPerView: 2,
        spaceBetween: 12,
      },
      992: {
        slidesPerView: 3,
        spaceBetween: 24,
      }
    }
  });
});

// Инициализация слайдера galSlider
document.querySelectorAll('.galSlider').forEach(n => {
  const mySwiperGal = new Swiper(n, {
    slidesPerView: 'auto',
    spaceBetween: 0,
    speed: 600,
    autoplay: true,
    breakpoints: {
      320: {      
        spaceBetween: 10,
      },
      1200: {  
        spaceBetween: 0,
      }
    }
  });
});

// Инициализация слайдера thinkSlider
document.querySelectorAll('.thinkSlider').forEach(n => {
  const mySwiperThink = new Swiper(n, {
    slidesPerView: 3,
    spaceBetween: 24,
    speed: 600,
    autoplay: false,
    navigation: {
      nextEl: n.closest('.swiperW')?.querySelector('.navArrowNext'),
      prevEl: n.closest('.swiperW')?.querySelector('.navArrowPrev'),
    },
    breakpoints: {
      320: {
        slidesPerView: 'auto',
        spaceBetween: 12,
      },
      768: {
        slidesPerView: 2,
        spaceBetween: 12,
      },
      992: {
        slidesPerView: 3,
        spaceBetween: 24,
      }
    }
  });
});

// Инициализация слайдера docSlider
document.querySelectorAll('.docSlider').forEach(n => {
  const mySwiperDoc = new Swiper(n, {
    slidesPerView: 'auto',
    spaceBetween: 24,
    speed: 600,
    autoplay: true,
    navigation: {
      nextEl: n.closest('.swiperW')?.querySelector('.navArrowNext'),
      prevEl: n.closest('.swiperW')?.querySelector('.navArrowPrev'),
    },
    breakpoints: {
      320: {
        slidesPerView: 'auto',
        spaceBetween: 12,
      },
      576: {
        spaceBetween: 12,
      },
      992: {
        spaceBetween: 24,
      }
    }
  });
});

let jsShowMore = document.querySelectorAll('.js-show-more');

jsShowMore.forEach(el => {
  el.addEventListener('click', () => {
    let linkText = el.textContent;
    let contentHidden = el.closest('.cardText').querySelector('.content');
    console.log(contentHidden);
    if (linkText == "Читать весь отзыв" || linkText == "Свернуть") {
      if (linkText == "Читать весь отзыв") {
        el.textContent = "Свернуть";
        contentHidden.classList.remove("content--hidden");
        contentHidden.classList.add("content--visible");
      } else {
        el.textContent = "Читать весь отзыв";
        contentHidden.classList.remove("content--visible");
        contentHidden.classList.add("content--hidden");
      }
    }

  });
});

$('.accordion-header').click(function () {
  // Находим текстовый контент, который идет сразу за кликнутым заголовком
  const currentContent = $(this).next('.accordion-content');

  // Закрываем абсолютно все блоки .accordion-content на странице, кроме текущего
  $('.accordion-content').not(currentContent).slideUp(300);

  // НАХОДИМ ВСЕ заголовки на странице, убираем у них класс active (кроме текущего)
  $('.accordion-header').not(this).removeClass('active');

  // Плавно переключаем видимость текущего контента
  currentContent.slideToggle(300);

  // Переключаем (добавляем/удаляем) класс active на самом кликнутом заголовке
  $(this).toggleClass('active');
});

// Мобильное меню шапки
document.querySelectorAll('.header').forEach((header) => {
  const toggle = header.querySelector('.hamburger');
  const links = header.querySelectorAll('.headerNav a');

  if (!toggle) return;

  const isMobile = () => window.matchMedia('(max-width: 991px)').matches;

  const openMenu = () => {
    header.classList.add('menu-open');
    toggle.classList.add('active');
    toggle.setAttribute('aria-expanded', 'true');
    document.body.classList.add('hidden');
  };

  const closeMenu = () => {
    header.classList.remove('menu-open');
    toggle.classList.remove('active');
    toggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('hidden');
  };

  toggle.addEventListener('click', () => {
    if (!isMobile()) return;
    header.classList.contains('menu-open') ? closeMenu() : openMenu();
  });

  toggle.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      toggle.click();
    }
  });

  links.forEach((link) => link.addEventListener('click', closeMenu));

  document.addEventListener('click', (e) => {
    if (!header.classList.contains('menu-open')) return;
    if (!e.target.closest('.headerNav') && !e.target.closest('.headerBR') && !e.target.closest('.hamburger')) {
      closeMenu();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && header.classList.contains('menu-open')) {
      closeMenu();
    }
  });

  window.addEventListener('resize', () => {
    if (!isMobile() && header.classList.contains('menu-open')) {
      closeMenu();
    }
  });
});