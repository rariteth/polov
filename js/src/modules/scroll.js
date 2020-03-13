import { $DOCUMENT, $WINDOW, $BODY, TABLET_WIDTH } from './globals.js';
import { IS_MOBILE_WIDTH, WINDOW_HEIGHT } from './helpers.js';

// Scroll to
// ---------

$DOCUMENT.on('click.scroll-to', '.js-scroll-to', function(e) {
  e.preventDefault();

  const $lnk = $(this);
  const $elem_to_scroll = $($lnk.attr('href'));
  const speed = $lnk.data('speed') || 150;
  const offset = $lnk.data('offset') || 0;

  $WINDOW.scrollTo($elem_to_scroll, { duration: speed, offset: offset });
});


// Scrolling to top
// ----------------

if (!IS_MOBILE_WIDTH()) {
  const $go_top_btn = $('<div class="go-top-btn"></div>');

  $go_top_btn.click(() => {
    $WINDOW.scrollTo(0, 200);
  });

  $WINDOW.scroll(() => {
    const scroll_top = $WINDOW.scrollTop();
    if (scroll_top > 0) {
      $go_top_btn.addClass('is-visible');
    } else {
      $go_top_btn.removeClass('is-visible');
    }
  });

  $BODY.append($go_top_btn);
}


// Promocode link pinning
// ----------------------

$WINDOW.on('resize.promocodePin promocodePinInit', function() {
  pinPromocodeLink();
}).trigger('promocodePinInit');

function pinPromocodeLink() {
  const $promocodeLink = $('.promocode-popup-link');
  const $footer = $('.footer');

  $WINDOW.off('scroll.promocodePin').on('scroll.promocodePin', function() {
    const scrollTop = $WINDOW.scrollTop();
    const windowHeight = $WINDOW.height();
    const footerPosition = $footer.offset().top;
    const distanceModifier = $WINDOW.width() <= TABLET_WIDTH ? 0 : 320; // 320 - тупо сдвиг, подобранный, чтобы попадало между обратным звонком и соцсетями
    const delta = (scrollTop + windowHeight - distanceModifier) - footerPosition;

    if (delta > 0) {
      $promocodeLink.css('marginBottom', delta);
    } else {
      $promocodeLink.css('marginBottom', 'auto');
    }
  });
}
