import {
  NOTEBOOK_WIDTH,
  TABLET_WIDTH,
  PORTRAIT_TABLET_WIDTH,
  SMALL_MOBILE_WIDTH,
} from './globals';

$('.js-slideshow').each(function() {
  const $this = $(this);

  $this.slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 7500,
    dots: true,
    arrows: false,
  });
});

$('.js-vitrine-slider').each(function() {
  const $this = $(this);
  const $prev = $this.closest('.js-vitrine-wrapper').find('.js-vitrine-prev');
  const $next = $this.closest('.js-vitrine-wrapper').find('.js-vitrine-next');

  $this.slick({
    slidesToShow: 5,
    slidesToScroll: 1,
    infinite: false,
    prevArrow: $prev,
    nextArrow: $next,
    responsive: [
      {
        breakpoint: NOTEBOOK_WIDTH + 1,
        settings: {
          slidesToShow: 4,
        },
      },
      {
        breakpoint: TABLET_WIDTH + 1,
        settings: {
          slidesToShow: 3,
        },
      },
      {
        breakpoint: PORTRAIT_TABLET_WIDTH + 1,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: SMALL_MOBILE_WIDTH + 1,
        settings: {
          slidesToShow: 1,
        },
      },
    ]
  });
});
