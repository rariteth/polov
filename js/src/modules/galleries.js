import { TOSRUS_DEFAULTS } from './globals';

// init tosrus static gallery
$('.js-gallery').each(function() {
  $(this).find('.js-gallery-item').tosrus(TOSRUS_DEFAULTS);
});


// product gallery
$('.js-product-gallery').slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  asNavFor: '.js-product-main-image',
  vertical: true,
  verticalSwiping: true,
  infinite: false,
  focusOnSelect: true,
});
$('.js-product-main-image').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows: false,
  fade: true,
  asNavFor: '.js-product-gallery',
  infinite: false,
});
