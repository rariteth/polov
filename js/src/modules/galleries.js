import { TOSRUS_DEFAULTS } from './globals';

// init tosrus static gallery
// $('.js-gallery').each(function() {
//   $(this).find('.js-gallery-item').tosrus(TOSRUS_DEFAULTS);
// });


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


var pswpElement = document.querySelectorAll('.pswp')[0];
var pswpUI = PhotoSwipeUI_Default;

var pswpSettings = {};

$('.js-gallery').each(createGallery);

function createGallery() {
  var elem = this;
  var $items = $(elem).find('.js-gallery-item');
  var sources = [];

  $.each($items, function(k, v) {
    var $this = $(this);
    var img = new Image();
    var name = $this.data('item-name');
    var href = $this.data('item-href');

    $.data(this, 'image-id', k);

    img.src = $(this).attr('href');
    img.addEventListener('load', function() {
      sources[k] = {
        src: img.src,
        w: this.width,
        h: this.height
      };

      if (name && href) sources[k].title = '<a href="' + href + '">' + name + '</a>';
    });
  });

  $items.on('click', function(ev) {
    ev.preventDefault();
    pswpSettings.index = $.data(this, 'image-id');
    var pswp = new PhotoSwipe(pswpElement, pswpUI, sources, pswpSettings);
    pswp.init();
  });
}
