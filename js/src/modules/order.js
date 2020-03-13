import { $WINDOW } from './globals.js';
import { IS_MOBILE_WIDTH } from './helpers.js';

const $order_aside = $('.js-order-fixed-panel');

if ($order_aside.length && !IS_MOBILE_WIDTH()) {
  const PANEL_OFFSET_TOP = 25;
  const PANEL_OFFSET_BOTTOM = 0;
  const $container = $('.js-order-page-layout');
  let aside_height = $order_aside.outerHeight() + PANEL_OFFSET_BOTTOM;
  let aside_position = $order_aside.offset().top;
  let bottom_limit = $container.offset().top + $container.height();
  let max_offset = bottom_limit - aside_height;

  $WINDOW.on('scroll.order-page-scroll', () => {
    let scroll_top = $WINDOW.scrollTop();
    let offset = scroll_top - aside_position + PANEL_OFFSET_TOP;

    if (offset < 0) {
      $order_aside.css('top', 0);
    } else if (offset >= 0) {
      if (scroll_top < max_offset - PANEL_OFFSET_TOP) {
        $order_aside.css('top', offset);
      } else {
        $order_aside.css('top', max_offset - aside_position);
      }
    }
  });
}
