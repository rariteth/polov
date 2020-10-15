import {
  TABLET_WIDTH,
  PORTRAIT_TABLET_WIDTH,
  SMALL_MOBILE_WIDTH,
} from './globals.js';


$('.js-homepage-slider').each(function() {
  const $this = $(this);

  $this.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
    $('.homepage-slider__progress div').css('width', '0').removeClass('is-active');
  });

  $this.on('init afterChange', function(event, slick, currentSlide, nextSlide) {
    $('.homepage-slider__progress div').css('width', '100%').addClass('is-active');
  });

  $this.slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 5000,
    dots: true,
    arrows: true,
    appendArrows: '.homepage-slider__controls',
    appendDots: '.homepage-slider__controls',
    pauseOnHover: false,

  });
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

$(function() {
  $(window).on('sliders-init resize', function() {

    $('.js-mobile-features-slider, .js-mobile-reviews-slider, .js-mobile-vitrine-slider, .js-mobile-news-slider')
      .each(function() {
      const $this = $(this);

      if ($(window).width() > SMALL_MOBILE_WIDTH) {
        if (!$this.hasClass('slick-initialized')) return;

        $this.slick('unslick');
      } else {
        $this.slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: false,
          dots: true,
          arrows: false,
        });
      }
    });

  }).trigger('sliders-init');
});

$('.js-gallery-slider').each(function() {
  const $this = $(this);
  const $parent = $this.parent();

  $this.slick({
    slidesToShow: 5,
    slidesToScroll: 1,
    infinite: false,
    arrows: true,
    appendArrows: $parent,
    responsive: [
      {
        breakpoint: SMALL_MOBILE_WIDTH + 1,
        settings: {
          slidesToShow: 4,
        },
      },
    ],
  });
});

