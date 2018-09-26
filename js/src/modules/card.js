import { IS_SMALL_MOBILE_WIDTH } from './helpers';

(function() {

  const $popup = $('#companion-popup');
  const $items = $('.js-toggle-companion');

  $items.click(function(e) {
    e.preventDefault();

    const $this = $(this);
    let link = $this.data('href');
    let src = $this.data('image');
    let article = $this.data('article');
    let price = $this.data('price');
    let $btn = $this.find('.js-companion-buy-btn').clone();

    $('.js-companion-link').attr('href', link);
    $('.js-companion-image').css('background-image', `url(${src})`);
    $('.js-companion-article').text(article);
    $('.js-companion-price').html((price > 0) ? price.toLocaleString() : '<span class="s11">Спец. цена, звоните!</span>');
    if (price == 0) {
      $('.js-companion-price').next('.currency').hide();
    } else {
      $('.js-companion-price').next('.currency').show();
    }
    $popup.find('.js-companion-buy-btn').replaceWith($btn);

    if ($this.hasClass('is-active')) {
      $popup.stop(true, true).fadeOut();
      $this.removeClass('is-active');
    } else {
      $popup.stop(true, true).fadeIn();
      $items.removeClass('is-active');
      $this.addClass('is-active');
    }
  });

  $('.js-close-companion').click(function() {
    $popup.stop(true, true).fadeOut();
    $items.removeClass('is-active');
  });

})();


if (IS_SMALL_MOBILE_WIDTH()) {
  let $triggers = $('.product-card--delivery-caption, .product-card--payment-caption');
  $triggers.click(function() {
    $triggers.parent().removeClass('is-active');
    $(this).parent().addClass('is-active');
  });
}


$('.product-card--spinner .amount-basket').on('change keyup paste', function() {
  const amount = $(this).val();

  if (amount < 1) return;

  $('.js-price').each(function() {
    const $priceBlock = $(this);
    const oneItemPrice = $priceBlock.data('price') != '' ? $priceBlock.data('price') : false;
    if (oneItemPrice) {
      const price = oneItemPrice * amount;
      $priceBlock.html(getPriceString(price));
    }
  });
});

function getPriceString(price) {
  return `${price.toLocaleString()} <span class="currency"><span>₽</span></span>`;
}
