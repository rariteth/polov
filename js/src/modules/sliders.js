import {
  TABLET_WIDTH,
  PORTRAIT_TABLET_WIDTH,
  SMALL_MOBILE_WIDTH,
  MOBILE_WIDTH,
} from './globals.js';


$('.js-homepage-slider').each(function() {
  const $this = $(this);
  const speed = 5000;
  const step = 5;
  let progressInterval;

  $this.slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: speed,
    dots: true,
    arrows: true,
    appendArrows: '.homepage-slider__controls',
    appendDots: '.homepage-slider__controls',
    pauseOnHover: true,
  });

  if ($(window).width() > SMALL_MOBILE_WIDTH) {
    $this.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
      clearInterval(progressInterval);
      $this.data('progress', 0);
      $('.homepage-slider__progress div').css('width', '0').removeClass('is-active');
    });

    $this.on('init afterChange', function(event, slick, currentSlide, nextSlide) {
      resumeProgress();
      $this.slick('slickSetOption', 'autoplaySpeed', speed);
    }).trigger('init');

    $this.hover(function() {
      clearInterval(progressInterval);
    }, function() {
      $this.slick('slickSetOption', 'autoplaySpeed', speed - speed * $this.data('progress') / 100, true);
      resumeProgress(parseInt($this.data('progress')));
    });

    function resumeProgress(percent = step) {
      progressInterval = setInterval(() => {
        percent += step;
        if (percent > 100) {
          percent = 100;
          clearInterval(progressInterval);
        }
        $('.homepage-slider__progress div').css('width', percent + '%').addClass('is-active');
        $this.data('progress', percent);
      }, speed / (100 / step));
    }
  }
});

$('.js-slideshow').each(function() {
  const $this = $(this);
  const $controls = $this.parent().find('.js-slider-controls');

  $this.slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 5000,
    dots: true,
    arrows: true,
    appendArrows: $controls,
    appendDots: $controls,
    pauseOnHover: false,
  });
});

$('.js-reviews-slider').each(function() {
  const $this = $(this);

  $this.slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    infinite: false,
    dots: false,
    arrows: true,
    responsive: [
      {
        breakpoint: TABLET_WIDTH + 1,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: MOBILE_WIDTH + 1,
        settings: {
          slidesToShow: 1,
          dots: true,
          arrows: false,
        },
      },
    ],
  });
});

$(function() {
  $(window).on('sliders-init resize ajaxPopupLoaded', function() {
    $('.js-mobile-features-slider, .js-mobile-reviews-slider, .js-mobile-vitrine-slider, .js-mobile-news-slider, .js-mobile-gallery-slider')
      .each(function() {
      const $this = $(this);
      const isVitrine = $this.hasClass('js-mobile-vitrine-slider');

      if ($(window).width() > SMALL_MOBILE_WIDTH) {
        if (!$this.hasClass('slick-initialized')) return;

        $this.slick('unslick');
      } else {
        if ($this.data('ps')) {
          $this.data('ps').destroy();
          $this.data('ps', null);
        }
        // $this.find('.ps__rail-x').remove();
        // $this.find('.ps__rail-y').remove();

        if ($this.hasClass('slick-initialized')) {
          $this.slick('unslick');
        }

        $this.slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: false,
          dots: true,
          arrows: false,
          adaptiveHeight: true,
          useTransform: isVitrine ? false : true,
        });

        if ($this.find('.first-ten').length) {
          $this.slick('slickFilter', function() {
            return $(this).find('.first-ten').length;
          });
        }
      }
    });

    $('.css-mobile-vitrine-slider').each(function() {
      const $slider = $(this);
      const $pager = $('<ul class="slick-dots"></ul>');
      const $products = $slider.find('.product');
      let productsObserver;
      let productObserveThrottleTimeout;

      if ($(window).width() > SMALL_MOBILE_WIDTH) {
        $slider.next('.vitrine').remove();
        return false;
      }

      if (!$slider.next('.vitrine').length) {
        $slider.after($('<div class="vitrine"></div>').append($pager));

        $slider.find('.product').each(function(index) {
          const $product = $(this);
          const $dot = $('<li><button></button></li>');
          $pager.append($dot);

          $dot.click(function() {
            $slider.scrollTo($product, 250);
          });
        });

        if ('IntersectionObserver' in window) {
          productsObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                let index = $(entry.target).index();
                $pager.find(`li:nth-child(${index + 1})`).addClass('slick-active')
                  .siblings().removeClass('slick-active');
              }
            });
          });

          $products.each(function() {
            productsObserver.observe(this);
          });
        } else {
          let productObserveThrottleTimeout;
          $slider[0].addEventListener('scroll', changeDots);
          $pager.find('li:first-child').addClass('slick-active');
          window.addEventListener('resize', changeDots);
          window.addEventListener('orientationChange', changeDots);
        }

        function changeDots() {
          if (productObserveThrottleTimeout) {
            clearTimeout(productObserveThrottleTimeout);
          }
          productObserveThrottleTimeout = setTimeout(() => {
            let index;
            let scrollLeft = $slider.scrollLeft();
            $products.each((i, product) => {
              if (scrollLeft < $(product)[0].offsetLeft) {
                index = i;
                return false;
              }
            });
            $pager.find(`li:nth-child(${index + 1})`).addClass('slick-active')
              .siblings().removeClass('slick-active');
          }, 20);
        }
      }
    });

    $('.js-gallery-thumbs').each(function() {
      const $this = $(this);
      const $connected = $this.closest('section').find('.js-gallery-slider');

      if ($this.hasClass('slick-initialized')) return;

      $this.slick({
        vertical: true,
        slidesToShow: 6,
        slidesToScroll: 1,
        infinite: false,
        arrows: true,
        dots: false,
        asNavFor: $connected,
        focusOnSelect: true,
      });
    });

    $('.js-gallery-slider').each(function() {
      const $this = $(this);
      const $connected = $this.closest('section').find('.js-gallery-thumbs');

      if ($this.hasClass('slick-initialized')) return;

      $this.slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: false,
        arrows: false,
        dots: false,
        asNavFor: $connected,
        responsive: [
          {
            breakpoint: SMALL_MOBILE_WIDTH,
            settings: {
              dots: true,
              adaptiveHeight: true,
            },
          }
        ],
      });
    });

  }).trigger('sliders-init');
});

$(function() {
  $('.js-content-gallery-slider').each(function() {
    const $this = $(this);

    $this.slick({
      slidesToShow: 2.8,
      slidesToScroll: 1,
      infinite: false,
      dots: false,
      arrows: true,
      responsive: [
        {
          breakpoint: SMALL_MOBILE_WIDTH,
          settings: {
            slidesToShow: 1,
            dots: true,
            arrows: false,
          },
        },
      ],
    });
  });
});
