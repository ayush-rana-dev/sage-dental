 // slider rept
    (function () {

  function initVerticalCarousel() {

    const sliders = document.querySelectorAll('.js-carousel');

    sliders.forEach(slider => {
      const list = slider.querySelector('.js-carousel-list');
      if (!list || slider.dataset.vCarouselInit === 'true') return;
      slider.dataset.vCarouselInit = 'true';

      // Wait until images load (WP lazy load safe)
      const images = list.querySelectorAll('img');
      let loaded = 0;

      images.forEach(img => {
        if (img.complete) {
          loaded++;
        } else {
          img.addEventListener('load', checkLoaded);
        }
      });

      function checkLoaded() {
        loaded++;
        if (loaded === images.length) start();
      }

      if (loaded === images.length) start();

      function start() {
        const height = list.offsetHeight;
        if (!height) return;

        const clone = list.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        if ('inert' in clone) clone.inert = true;
        slider.appendChild(clone);

        let pos = 0;
        const speed = 0.85; // adjust speed

        list.style.transform = 'translateY(0)';
        clone.style.transform = `translateY(${height}px)`;

        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced) slider.dataset.paused = 'true';
        let hoverPaused = false;

        slider.addEventListener('mouseenter', () => hoverPaused = true);
        slider.addEventListener('mouseleave', () => hoverPaused = false);

        const applyPos = function() {
          list.style.transform = `translateY(${pos}px)`;
          clone.style.transform = `translateY(${pos + height}px)`;
        };

        slider._sageStep = function(dir) {
          const firstItem = list.querySelector('.carousel__item');
          const stepPx = firstItem ? (firstItem.offsetHeight + 32) : Math.max(240, Math.round(height / 3));
          pos += (dir < 0 ? stepPx : -stepPx);
          while (pos <= -height) pos += height;
          while (pos > 0) pos -= height;
          applyPos();
        };

        function animate() {
          if (!hoverPaused && slider.dataset.paused !== 'true') {
            pos -= speed;

            if (Math.abs(pos) >= height) {
              pos = 0;
            }

            applyPos();
          }
          requestAnimationFrame(animate);
        }

        requestAnimationFrame(animate);
      }
    });
  }

  // WordPress-safe init
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initVerticalCarousel);
  } else {
    initVerticalCarousel();
  }

})();


jQuery('#menu-item-37082').after(
  '<li class="menu-item menu-item-type-custom menu-item-object-custom">' +
  '<a href="javascript:void(0)" onclick="window.ours_consent.showPreferences();" class="osano-cookie-preferences-link">Cookie Preferences <svg xmlns="http://www.w3.org/2000/svg" width="7" height="11" viewBox="0 0 7 11" fill="none"> <path d="M1 10L5.5 5.5L1 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </svg></a>' + '</a>'
);

jQuery('#menu-item-47337').after(
  '<li class="menu-item menu-item-type-custom menu-item-object-custom">' +
  '<a href="javascript:void(0)" onclick="window.ours_consent.showPreferences();" class="osano-cookie-preferences-link">Preferencias de cookies <svg xmlns="http://www.w3.org/2000/svg" width="7" height="11" viewBox="0 0 7 11" fill="none"> <path d="M1 10L5.5 5.5L1 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </svg></a>' + '</a>'
);

jQuery(document).ready(function($) {
    function syncSlickAccessibility(scope) {
        var $sliders = scope ? $(scope) : $('.logo-slider, .testimonial_slider, .mobile-card-wrap');
        $sliders.each(function() {
            var $slider = $(this);
            $slider.find('.slick-slide').each(function() {
                var $slide = $(this);
                var isCloned = $slide.hasClass('slick-cloned');
                var isActive = !isCloned && $slide.hasClass('slick-active');
                $slide.attr('aria-hidden', isActive ? 'false' : 'true');
                if (isActive) {
                    $slide.removeAttr('tabindex');
                } else {
                    $slide.attr('tabindex', '-1');
                }
                if ('inert' in this) this.inert = !isActive;
                $slide.find('a, button, input, select, textarea').attr('tabindex', isActive ? '0' : '-1');
                if (isCloned) {
                    $slide.find('img').attr('alt', '').attr('aria-hidden', 'true');
                }
            });
        });
    }

    syncSlickAccessibility();
    setTimeout(function() { syncSlickAccessibility(); }, 250);
    $(document).on('init reInit beforeChange afterChange setPosition', '.logo-slider, .testimonial_slider, .mobile-card-wrap', function() {
        var self = this;
        syncSlickAccessibility(self);
        setTimeout(function() { syncSlickAccessibility(self); }, 0);
    });
});

jQuery(document).ready(function($) {
  $('.prev_arrow_p, .next_arrow_n').removeAttr('aria-controls');
});


jQuery(document).ready(function ($) {
    var $container = $('.category-post-news');

    $container.css('cursor', 'pointer');

    $container.on('click', function () {
        var link = $(this).data('feature-link');

        if (link) {
            window.location.href = link;
        }
    });
});

jQuery(function ($) {
    $('.cat-heading')
        .css('cursor', 'pointer')
        .on('click', function () {
            const link_cat = $(this).data('cat-feature-link');

            if (link_cat) {
                window.location.href = link_cat;
            }
        });
});


// const phoneEl = document.querySelector('.sage-formatted-number');

// if (!phoneEl) {
//   console.log("Phone element not found");
// } else {
//   const newNumber = phoneEl.textContent.trim();

//   const paragraphs = document.querySelectorAll('.main-row.row-count-2 p');

//   paragraphs.forEach(p => {
//     // Match both variations
//     if (/Contact our (dental )?office/i.test(p.textContent)) {

//       p.textContent = p.textContent.replace(
//         /\(\d{3}\)\s?\d{3}-\d{4}/,
//         newNumber
//       );

//       console.log("Updated:", p.textContent);
//     }
//   });
// }

document.addEventListener("DOMContentLoaded", function () {
  const counters = document.querySelectorAll(".sagecare-member-sec .row>div .sagecare-member");
  const section = document.querySelector(".sagecare-member-sec .row");

  console.log("Counters found:", counters.length);
  console.log("Section found:", section);

  if (!section || counters.length === 0) {
    console.warn("Section or counters not found!");
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          counters.forEach(counter => counter.classList.add("open"));
          observer.disconnect();
        }
      });
    },
    { threshold: 0.3 }
  );

  observer.observe(section);
});



