import { $WINDOW } from './globals';
import { IS_MOBILE_WIDTH } from './helpers';

const $order_aside = $('.order-page--aside');

if ($order_aside.length && !IS_MOBILE_WIDTH()) {
  const PANEL_OFFSET = 30;
  const $container = $('.order-page--container');
  let aside_height = $order_aside.outerHeight();
  let aside_position = $order_aside.offset().top;
  let bottom_limit = $container.offset().top + $container.height();
  let max_offset = bottom_limit - aside_height;

  $WINDOW.on('scroll.order-page-scroll', () => {
    let scroll_top = $WINDOW.scrollTop();
    let offset = scroll_top - aside_position + PANEL_OFFSET;

    if (offset < 0) {
      $order_aside.css('top', 0);
    } else if (offset >= 0) {
      console.log(max_offset, scroll_top);
      if (scroll_top < max_offset - PANEL_OFFSET) {
        $order_aside.css('top', offset);
      } else {
        $order_aside.css('top', max_offset - aside_position);
      }
    }
  });
}
