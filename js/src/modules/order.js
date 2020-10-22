import { $WINDOW } from './globals.js';
import { IS_LANDSCAPE_MOBILE_WIDTH, IS_TABLET_WIDTH } from './helpers.js';

const $orderAside = $('.js-order-fixed-panel');

if ($orderAside.length && !IS_LANDSCAPE_MOBILE_WIDTH()) {
  const PANEL_OFFSET_TOP = IS_TABLET_WIDTH ? 5 + $('.header').height() : 25;
  const PANEL_OFFSET_BOTTOM = 25;
  const $container = $('.order-page__content');
  let asideHeight = $orderAside.outerHeight() + PANEL_OFFSET_BOTTOM;
  let asidePosition = $orderAside.offset().top;
  let bottomLimit = $container.offset().top + $container.height();
  let maxOffset = bottomLimit - asideHeight;

  $WINDOW.on('resize basketHeightChange', function() {
    asideHeight = $orderAside.outerHeight() + PANEL_OFFSET_BOTTOM;
    asidePosition = $orderAside.offset().top;
    bottomLimit = $container.offset().top + $container.height();
    maxOffset = bottomLimit - asideHeight;
  });

  $WINDOW.on('scroll.order-page-scroll', () => {
    const scroll_top = $WINDOW.scrollTop();
    const offset = scroll_top - asidePosition + PANEL_OFFSET_TOP;

    if (offset < 0) {
      $orderAside.css('top', 0);
    } else if (offset >= 0) {
      if (scroll_top < maxOffset - PANEL_OFFSET_TOP) {
        $orderAside.css('top', offset);
      } else {
        $orderAside.css('top', maxOffset - asidePosition);
      }
    }
  });
}
