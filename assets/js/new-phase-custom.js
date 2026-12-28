jQuery(document).ready(function ($) {

    /* ================= Logo Slider ================= */
    $('.logo-slider').slick({
        accessibility: false,
        infinite: true,
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 0,       // continuous scroll
        speed: 7000,
        cssEase: 'linear',
        arrows: false,
        dots: false,
        pauseOnHover: true,
        responsive: [
            {
                breakpoint: 1024,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 2 }
            },
            {
                breakpoint: 480,
                settings: { slidesToShow: 1 }
            }
        ]
    });


    /* ================= Testimonial Slider ================= */
    $('.testimonial_slider').slick({
        accessibility: false,
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        speed: 500,
        arrows: true,
        dots: false,
        prevArrow: '.slider_btn button.left_arrow',
        nextArrow: '.slider_btn button.right_arrow'
    });


    /* ================= Saving Slider ================= */
    $('.saving_slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        centerMode: true,
        centerPadding: '0px',
        arrows: true,
        dots: false,
        autoplay: false,
        speed: 400,
        prevArrow: '.slider_btn .prev_arrow',
        nextArrow: '.slider_btn .next_arrow',
        responsive: [
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    centerMode: false
                }
            }
        ]
    });

    /* ================= dentists Slider ================= */
    $('.sage-dentists-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
       
        arrows: true,
        dots: false,
        autoplay: false,
        speed: 400,
      
        responsive: [
            {
                breakpoint: 1200,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 2 }
            },
            {
                breakpoint: 640,
                settings: { slidesToShow: 1 }
            }
        ]
    });
    
    

    



});


// header menu
jQuery(document).ready(function ($) {

    $(document).on('mouseenter', 'header li.nav-item ul.sub-menu li.menu-item', function () {
        $(this)
            .addClass('active')
            .siblings()
            .removeClass('active');
    });

    // First active when submenu appears
    $('header li.nav-item ul.sub-menu').each(function () {
        $(this).find('li.menu-item').first().addClass('active');
    });

});
// header menu end






jQuery(document).ready(function ($) {

    let counterPlayed = false;

    $(window).on('scroll load', function () {

        if (counterPlayed) return;

        let section = $('.counter_main');

        if (!section.length) return;

        let sectionTop = section.offset().top;
        let sectionHeight = section.outerHeight();
        let windowBottom = $(window).scrollTop() + $(window).height();

        // jab section viewport me aaye
        if (windowBottom > sectionTop + sectionHeight / 4) {
            counterPlayed = true;
            startCounters();
        }
    });

    function startCounters() {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        $('.counter_sec .number-counter').each(function () {

            let $this = $(this);
            let text = $this.text().trim();
            let number = parseInt(text.replace(/\D/g, ''));

            if (!number || reduced) {
                $this.text(text);
                return;
            }

            let suffix = text.replace(/\d+/, '');
            let count = 0;
            let step = Math.max(1, Math.ceil(number / 20));
            let speed = 80;

            let interval = setInterval(function () {
                count = Math.min(number, count + step);
                $this.text(count + suffix);

                if (count >= number) {
                    $this.text(text);
                    clearInterval(interval);
                }
            }, speed);
        });
    }

});

jQuery(document).ready(function ($) {
    $('.tips_sec .wraper').hover(
        function () { // mouse enter
            $(this).addClass('active');
        },
        function () { // mouse leave
            $(this).removeClass('active');
        }
    );
});



// circle tabing js
jQuery(document).ready(function ($) {
    // Get the first SVG to clone it
    const $firstSvg = $('.content-right-svg-only[data-index="1"] svg').first();

    // Add SVG to second div if it doesn't have one
    if ($('.content-right-svg-only[data-index="2"] svg').length === 0) {
        console.log('Adding SVG to second div...');
        const $clonedSvg = $firstSvg.clone();
        $('.content-right-svg-only[data-index="2"]').prepend($clonedSvg);
    }

    // Only target paths 2-9 for click events
    $(document).on('click', 'svg [id^="path-"]:not(#path-1)', function () {
        const $clickedPath = $(this);
        const pathId = $clickedPath.attr('id');
        const index = pathId.split('-')[1];

        // Update content sections
        $('.content-right-svg-only').removeClass('active');
        $(`.content-right-svg-only[data-index="${index}"]`).addClass('active');

        // Reset all paths 2-9 to normal first
        $('svg [id^="path-"]:not(#path-1)').removeClass('active-path inactive-path');

        // Then add active class to clicked path and inactive to others
        $('svg [id^="path-"]:not(#path-1)').each(function () {
            const $currentPath = $(this);
            const currentPathId = $currentPath.attr('id');

            if (currentPathId === pathId) {
                $currentPath.addClass('active-path');
            } else {
                $currentPath.addClass('inactive-path');
            }
        });

        // Keep path-1 always normal (no classes)
        $('svg #path-1').removeClass('active-path inactive-path');
    });

    // Click event for path-1 - reset everything to normal
    $(document).on('click', 'svg #path-1', function () {
        // Reset content sections - show first one
        $('.content-right-svg-only').removeClass('active');
        $('.content-right-svg-only[data-index="1"]').addClass('active');

        // Remove all classes from all paths (reset to normal)
        $('svg [id^="path-"]').removeClass('active-path inactive-path');
    });

    // Initialize - default to path-1 active content
    const $activeSection = $('.content-right-svg-only.active');
    if ($activeSection.length) {
        const activeIndex = $activeSection.data('index');
        // Don't trigger click on any path by default
    } else {
        $('.content-right-svg-only').first().addClass('active');
    }
});
// circle tabing js exit




// gsap code start 
function initSvgScroll() {

    if (!window.gsap || !window.ScrollTrigger) return;

    gsap.registerPlugin(ScrollTrigger);

    ScrollTrigger.getAll().forEach(t => t.kill());



    // acordion tabs animation gsap

    // gsap.registerPlugin(ScrollTrigger);

    // document.querySelectorAll('.accordian-sec.faq-global-sec .row')
    //     .forEach(card => {
    //         gsap.to(card, {
    //             scale: 0.7,
    //             opacity: 0,
    //             scrollTrigger: {
    //                 trigger: card,
    //                 start: "top 30%",
    //                 end: "bottom 10%",
    //                 scrub: 1,
    //                 markers: true
    //             }
    //         });
    //     });
        
        
        
        

    // acordion tabs animation gsap end

    // banner animation - gsap

   
   const items = document.querySelectorAll('.wave-item');
    const master = gsap.timeline({ repeat: -1 });
    let heroCaptionUpdate = null;

    if (typeof window !== "undefined") {
        const section = document.querySelector(".baner");
        const bgImages = [];
        const galleryImages = document.querySelectorAll('.images-gallery-kids .kids-banner-slider');
        galleryImages.forEach(img => bgImages.push(img.src));
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.__sageHeroControl = {
            timeline: master,
            section: section,
            bgImages: bgImages,
            items: items,
            currentIndex: 0,
            setSlide: function (idx) {
                if (!section || !bgImages.length) return;
                const safeIdx = ((idx % bgImages.length) + bgImages.length) % bgImages.length;
                this.currentIndex = safeIdx;
                section.style.backgroundImage = `url(${bgImages[safeIdx]})`;
                const capEl = document.getElementById('sage-hero-slide-caption');
                const waveBtn = items[safeIdx] ? items[safeIdx].querySelector('.wave-btn') : null;
                if (capEl && waveBtn) capEl.textContent = waveBtn.textContent.trim();
                const statusEl = document.getElementById('sage-hero-slide-status');
                if (statusEl) statusEl.textContent = `Highlight ${safeIdx + 1} of ${bgImages.length}`;
            },
            pause: function () { master.pause(); if (section) section.dataset.heroPaused = 'true'; },
            play: function () { master.resume(); if (section) section.dataset.heroPaused = 'false'; },
            isPaused: function () { return master.paused(); }
        };
        heroCaptionUpdate = function (i) {
            if (window.__sageHeroControl) window.__sageHeroControl.setSlide(i);
        };
        if (reduced) master.pause();

        // ✅ PRELOAD all images on page load
        const images = [];
        bgImages.forEach(src => {
            const img = new Image();
            img.src = src;
            images.push(img);
        });

        // Check if we have images
        if (bgImages.length === 0) {
            console.error('No images found in gallery');
            //return;
        }

        // Add CSS for smooth transition
        const style = document.createElement('style');
        style.textContent = `
    .baner {
      transition: background-image 1.2s ease-in-out !important;
      background-size: cover !important;
      background-position: center !important;
      background-repeat: no-repeat !important;
    }
  `;
        document.head.appendChild(style);

        items.forEach((item, i) => {
            const path = item.querySelector('.wave-path');
            const dot = item.querySelector('.wave-dot');
            const btn = item.querySelector('.wave-btn');
            const inner = item.querySelector('.btn-inner');
            const color = item.dataset.color;

            path.setAttribute('stroke', color);
            dot.setAttribute('fill', color);

            btn.style.backgroundColor = `rgba(
      ${parseInt(color.slice(1, 3), 16)}, 
      ${parseInt(color.slice(3, 5), 16)}, 
      ${parseInt(color.slice(5, 7), 16)}, 
      0.3
    )`;

            const length = path.getTotalLength();
            const start = 0.2 + Math.random() * 0.1;
            const progress = { v: start };

            gsap.set(path, { strokeDasharray: length, strokeDashoffset: length * (1 - start) });
            const p0 = path.getPointAtLength(length * start);

            gsap.set(dot, { x: p0.x, y: p0.y, opacity: 1 });

            const tl = gsap.timeline({
                onStart: () => {
                    // Use modulo to cycle through images based on available items
                    const imgIndex = i % bgImages.length;
                    section.style.backgroundImage = `url(${bgImages[imgIndex]})`;
                    if (heroCaptionUpdate) heroCaptionUpdate(imgIndex);
                }
            });

            tl.to(progress, {
                v: 1,
                duration: 2,
                ease: "power2.inOut",
                onUpdate: () => {
                    const p = path.getPointAtLength(progress.v * length);
                    gsap.set(dot, { x: p.x, y: p.y });
                    path.style.strokeDashoffset = length * (1 - progress.v);
                }
            });

            tl.to(btn, { opacity: 1, scaleX: 1, duration: 0.6, ease: "power2.out" });
            tl.to(inner, { opacity: 1, x: 0, duration: 0.5, ease: "power2.out" }, "-=0.3");
            tl.to({}, { duration: 2 });

            tl.to(progress, {
                v: start,
                duration: 3,
                ease: "power2.inOut",
                onStart: () => {
                    gsap.to(btn, { opacity: 0, scaleX: 0, duration: 0.4 });
                },
                onUpdate: () => {
                    const p = path.getPointAtLength(progress.v * length);
                    gsap.set(dot, { x: p.x, y: p.y });
                    path.style.strokeDashoffset = length * (1 - progress.v);
                }
            });

            master.add(tl);
        });
    }

    // jQuery(function($){
    //   $('.mobileToggleBtn').on('click', function(){
    //     $('header').toggleClass('menu-open');
    //   });
    // });
    // banner gsap animation end
    
    
    

    // card animation on scroll
    // card animation on scroll
gsap.registerPlugin(ScrollTrigger);

// Select all cards
const cards = gsap.utils.toArray(".loop-card");
const wrapper = document.querySelector(".tips_sec .loop-wrapper");
let rotationCount = 0;
let scrollTimeout = null;

const minWidth = 70;   // %
const maxWidth = 100;  // %
const startTop = 80;   // px
const topStep = 20;    // px gap

function updateCardsOrder() {
    cards.forEach((card, index) => {
        const isFront = index === 0;
        const progress = 1 - (index / Math.max(cards.length - 1, 1));

        card.classList.toggle("active", isFront);
        card.setAttribute("aria-hidden", isFront ? "false" : "true");
        if ("inert" in card) card.inert = !isFront;
        card.querySelectorAll("a, button").forEach((el) => {
            if (isFront) el.removeAttribute("tabindex");
            else el.setAttribute("tabindex", "-1");
        });

        gsap.to(card, {
            width: gsap.utils.interpolate(minWidth, maxWidth, progress) + "%",
            top: startTop - index * topStep + "px",
            zIndex: cards.length - index,
            duration: 0.5,
            ease: "power2.out"
        });
    });
}

if (cards.length) updateCardsOrder();

const totalCards = cards.length;

// Arrow navigation
const nextBtn = document.querySelector(".arrow-next");
const prevBtn = document.querySelector(".arrow-prev");

if (nextBtn) {
    nextBtn.addEventListener("click", () => {
        if (!cards.length) return;
        const first = cards.shift();
        cards.push(first);
        updateCardsOrder();
    });
}

if (prevBtn) {
    prevBtn.addEventListener("click", () => {
        if (!cards.length) return;
        const last = cards.pop();
        cards.unshift(last);
        updateCardsOrder();
    });
}

if (wrapper) {
    wrapper.addEventListener("mouseenter", () => {
        wrapper.addEventListener("wheel", onScrollCards, { passive: false });
        rotationCount = 0; // Reset counter on enter
    });

    wrapper.addEventListener("mouseleave", () => {
        wrapper.removeEventListener("wheel", onScrollCards);
    });
}
 
function onScrollCards(e) {
    e.preventDefault();
    if (scrollTimeout) return;
    scrollTimeout = setTimeout(() => scrollTimeout = null, 200);
    if (e.deltaY > 0) {
        // Scroll Down
        rotationCount++;
        // After rotating through all cards, scroll to next section
        if (rotationCount >= totalCards) {
            const nextSection = document.querySelector(".next-section");
            if (nextSection) {
                wrapper.removeEventListener("wheel", onScrollCards);
                gsap.to(window, {
                    scrollTo: nextSection,
                    duration: 1,
                    ease: "power2.inOut",
                    onComplete: () => {
                        rotationCount = 0;
                    }
                });
                return;
            }
        }
        const first = cards.shift();
        cards.push(first);
    } else {
        // Scroll Up
        rotationCount--;
        // After rotating backwards through all cards, scroll to prev section
        if (rotationCount <= -totalCards) {
            const prevSection = document.querySelector(".prev-section");
            if (prevSection) {
                wrapper.removeEventListener("wheel", onScrollCards);
                gsap.to(window, {
                    scrollTo: prevSection,
                    duration: 1,
                    ease: "power2.inOut",
                    onComplete: () => {
                        rotationCount = 0;
                    }
                });
                return;
            }
        }
        const last = cards.pop();
        cards.unshift(last);
    }
    updateCardsOrder();
}



    // card animation on scroll exit



}

// new scroll start code

function initSvgScrollt() {

    if (!window.gsap || !window.ScrollTrigger) return;

    gsap.registerPlugin(ScrollTrigger);

    // kill old triggers
    ScrollTrigger.getAll().forEach(t => t.kill());

    gsap.utils.toArray(".svg-wrap-new").forEach((wrap) => {

        const path = wrap.querySelector("svg.fill-color path");
        if (!path) return;

        const length = path.getTotalLength();

        // detect direction (top-to-bottom or bottom-to-top)
        const startPoint = path.getPointAtLength(0);
        const endPoint = path.getPointAtLength(length);

        const isBottomToTop = startPoint.y < endPoint.y ? false : true;

        // set initial stroke state
        gsap.set(path, {
            strokeDasharray: length,
            strokeDashoffset: isBottomToTop ? -length : length
        });

const wrapHeight = wrap.offsetHeight;

        // animate stroke
        gsap.to(path, {
            strokeDashoffset: 0,
            ease: "none",
            scrollTrigger: {
                trigger: wrap,
                        start: "top 100%",
                end: "bottom 60%",
                scrub: 1,
                // markers: true
            }
        });

    });



    // new scroll icon
    gsap.registerPlugin(ScrollTrigger);

    // ICON animations (per icon)
    gsap.utils.toArray(".secroll_sec_new span.icon-comon").forEach((el) => {

        // Background gradient
        gsap.fromTo(el,
            {
                backgroundImage: "none"
            },
            {
                backgroundImage: "linear-gradient(97.08deg, #257CE1 6.77%, #6CAA43 100.14%)",
                scrollTrigger: {
                    trigger: el,
                    start: "top 80%",
                    end: "bottom 50%",
                    scrub: 1,
                    // markers: true
                }
            }
        );

        // SVG stroke animation
        gsap.fromTo(
            el.querySelectorAll("svg path"),
            {
                stroke: "transparent"
            },
            {
                fill: "#fff",
                ease: "none",
                scrollTrigger: {
                    trigger: el,
                    start: "top 80%",
                    end: "bottom 70%",
                    scrub: 1
                }
            }
        );

    });


    // MAIN ROW animations (per row)
    gsap.utils.toArray(".secroll_sec_new .main-row .inro").forEach((row) => {
        gsap.from(row, {
            opacity: 0.5,
            y: 15,
            scrollTrigger: {
                trigger: row,
                start: "top 85%",
                end: "bottom 70%",
                scrub: 1,
                // markers: true
            }
        });
    });






    // new scroll icon end
    
    
    
    
    // acordion tabs animation gsap
    
      gsap.registerPlugin(ScrollTrigger);

    if (typeof gsap !== 'undefined' && typeof gsap.matchMedia === 'function') {
        var sageAccordionMM = gsap.matchMedia();
        sageAccordionMM.add('(min-width: 992px) and (prefers-reduced-motion: no-preference)', function () {
            document.querySelectorAll('.accordian-sec.faq-global-sec .row')
                .forEach(function (card) {
                    gsap.to(card, {
                        scale: 0.7,
                        opacity: 0,
                        scrollTrigger: {
                            trigger: card,
                            start: "top 30%",
                            end: "bottom 10%",
                            scrub: 1
                        }
                    });
                });
        });
    }
            // acordion tabs animation gsap end




gsap.registerPlugin(ScrollTrigger);

gsap.from(".tabs-sec .wrapper .left", {
  opacity: 0,
  y: 50,
  duration: 1,
  ease: "power2.out",
  scrollTrigger: {
    trigger: ".tabs-sec .wrapper",
    
     start: "top 70%",
        end: "bottom 50%",
        scrub: 1,
    // markers: true
  }
});

gsap.from(".tabs-sec .wrapper .right", {
  opacity: 0,
  y: 50,
  duration: 3,
  ease: "power2.out",
  scrollTrigger: {
    trigger: ".tabs-sec .wrapper",
    
     start: "top 80%",
        end: "bottom 60%",
        scrub: 1,
    }
});


}

/* call after full load */
window.addEventListener("load", initSvgScrollt);

// new scroll end code



jQuery(document).ready(initSvgScroll);
jQuery(window).on('load', () => ScrollTrigger.refresh());

// gsap code exit 







jQuery(document).ready(function ($) {

  $(document).on('click', 'a.img[href^="#"]', function (e) {

    e.preventDefault();
    e.stopPropagation();

    var target = $(this).attr('href');
    var $target = $(target);

    if ($target.length) {
      var targetEl = $target.get(0);
      var focusTarget = targetEl.querySelector('.img_wraper a.img, a[href]') || targetEl;
      if (focusTarget === targetEl && !targetEl.hasAttribute('tabindex')) {
        targetEl.setAttribute('tabindex', '-1');
      }

      $('html, body').stop(true).animate({
        scrollTop: $target.offset().top - 100
      }, 500);

      setTimeout(function () {
        if (focusTarget && typeof focusTarget.focus === 'function') {
          focusTarget.focus({ preventScroll: true });
        }
      }, 0);

    }

  });

});

// new_patient_slider

jQuery(document).on('click', '#check-availability, #book-now, #back-button', function () {
    setTimeout(function () {
        jQuery('html, body').animate({
            scrollTop: jQuery('#sage-form').offset().top
        }, 400);
    }, 200);
});

jQuery(document).ready(function () {
    jQuery('.new_patient_slider').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        autoplay: false,
        speed: 400,
          prevArrow: '.patient_offers .prev_arrow',
        nextArrow: '.patient_offers .next_arrow',
         responsive: [
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
// new_patient_slider end


