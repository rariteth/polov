import { $DOCUMENT, $WINDOW, $BODY, TABLET_WIDTH } from './globals.js';
import { IS_MOBILE_WIDTH, WINDOW_HEIGHT } from './helpers.js';

// Scroll to
// ---------

$DOCUMENT.on('click.scroll-to', '.js-scroll-to', function(e) {
  e.preventDefault();

  const $lnk = $(this);
  const $elem_to_scroll = $($lnk.attr('href'));
  const speed = $lnk.data('speed') || 150;
  const offset = $lnk.data('offset') || IS_MOBILE_WIDTH() ? -$('.header').height() : -$('.header__catalogue').height();

  $WINDOW.scrollTo($elem_to_scroll, { duration: speed, offset: offset });
});


// Scrolling to top
// ----------------

// if (!IS_MOBILE_WIDTH()) {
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
// }

// Scroll direction
// ----------------

let lastScrollPosition = $(window).scrollTop();
$(window).scroll(_.throttle(() => {
  const scrollPosition = $(window).scrollTop();

  if (lastScrollPosition < scrollPosition) {
    $('body').addClass('scrolled-down').removeClass('scrolled-up');
  } else {
    $('body').addClass('scrolled-up').removeClass('scrolled-down');
  }

  lastScrollPosition = scrollPosition;
}, 300));


// Custom scrollbar
// ----------------

$('.js-scrollbar').each(function() {
  const ps = new PerfectScrollbar($(this)[0], {
    // suppressScrollX: true
  });

  $(this).data('ps', ps);

  $(window).resize(function() {
    ps.update();
  });
});

// Articles navigation
// ----------------

$(function() {
  const $navElements = $('*[data-nav]'); // + h2
  const $navBlock = $('.js-articles-nav ol');

  if($navElements.length) {

    if($navElements.length > 0) {
      $navElements.each(function() {
        const $this = $(this);

        $navBlock.append(`<li><a href="#${$this.attr('id')}" class="js-scroll-to" data-offset="-50">${$this.data('nav')}</a></li>`);
      });

      $navBlock.parent().show();
    }

    $WINDOW.on('scroll', () => {
      const $nav = $('.js-articles-nav');
      const $navPos = $nav.offset().top;
      const $hidePoint = $('.js-feedback-section').offset().top - 600 - $nav.height();

      if( $hidePoint <= $navPos ) {
        $nav.addClass('--hidden');
      } else {
        $nav.removeClass('--hidden');
      }
    });
  }


});
