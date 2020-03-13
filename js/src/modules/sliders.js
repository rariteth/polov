import {
  TABLET_WIDTH,
  PORTRAIT_TABLET_WIDTH,
  SMALL_MOBILE_WIDTH,
} from './globals.js';

$('.js-slideshow').each(function() {
  const $this = $(this);

  $this.slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 5000,
    dots: true,
    arrows: true,
    pauseOnHover: false,
  });
});

$('.js-vitrine-slider').each(function() {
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
        breakpoint: TABLET_WIDTH + 1,
        settings: {
          slidesToShow: 4,
        },
      },
      {
        breakpoint: PORTRAIT_TABLET_WIDTH + 1,
        settings: {
          slidesToShow: 3,
        },
      },
      {
        breakpoint: SMALL_MOBILE_WIDTH + 1,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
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

