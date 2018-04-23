import { $WINDOW, $BODY } from './globals';
import { WINDOW_HEIGHT, IS_SMALL_MOBILE_WIDTH } from './helpers';

(() => {
  const $card_page = $('.product-card');

  if ($card_page.length < 1) return;

  // Фиксируем кнопку Купить для мобильных внизу экрана, пока не доскроллим до нее
  let $buyButton = $('.product-card--buy-btn');
  let buyButtonPosition = $buyButton.offset().top;

  function buyButtonIsInScroll() {
    return $WINDOW.scrollTop() + WINDOW_HEIGHT > buyButtonPosition;
  }

  if (IS_SMALL_MOBILE_WIDTH()) {
    $WINDOW.on('scroll.buyBtnFix buyBtnInit', function() {
      if (buyButtonIsInScroll()) {
        $buyButton.removeClass('is-fixed')
      } else {
        $buyButton.addClass('is-fixed');
      }
    }).trigger('buyBtnInit');
  }

})();
