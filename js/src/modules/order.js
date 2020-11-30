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

$('.js-copy').click(function() {
  const $block = $(this).find('.js-code');
  const text = $block.text();
  copyToClipboard(text);
});

function copyToClipboard(text) {
  if (window.clipboardData && window.clipboardData.setData) {
    // Internet Explorer-specific code path to prevent textarea being shown while dialog is visible.
    return clipboardData.setData('Text', text);
  }
  else if (document.queryCommandSupported && document.queryCommandSupported('copy')) {
    const textarea = document.createElement('textarea');
    textarea.textContent = text;
    textarea.style.position = 'fixed';  // Prevent scrolling to bottom of page in Microsoft Edge.
    document.body.appendChild(textarea);
    textarea.select();
    try {
      return document.execCommand('copy');  // Security exception may be thrown by some browsers.
    }
    catch (ex) {
      console.warn('Copy to clipboard failed.', ex);
      return false;
    }
    finally {
      document.body.removeChild(textarea);
    }
  }
}

(() => {
  const $promocodePopup = $('.js-promocode-float');

  if (!$promocodePopup.length) return;

  const timeToShow = $promocodePopup.data('inactiveTime') * 1000;
  const $timer = $('.js-promocode-timer');
  const $minutes = $('.js-promocode-timer-minutes');
  const $seconds = $('.js-promocode-timer-seconds');
  const startTime = $timer.data('timer');
  let seconds;
  let minutes;
  let countdownFunction;
  let timerFunction

  function initTimer() {
    seconds = startTime % 60;
    minutes = (startTime - seconds) / 60;
    setTime();
  }

  function setTime() {
    $minutes.text(toTwoDigits(minutes));
    $seconds.text(toTwoDigits(seconds));
  }

  function toTwoDigits(number) {
    if (number < 10) {
      return '0' + number;
    }
    return number;
  }

  function startTimer() {
    countdownFunction = setInterval(() => {
      seconds -= 1;
      if (seconds < 0) {
        seconds = 59;
        minutes -= 1;
      }
      if (minutes == 0 && seconds == 0) {
        stopTimer();
      }
      setTime();
    }, 1000);
  }

  function stopTimer() {
    clearInterval(countdownFunction);
  }

  initTimer();

  function setShowTime() {
    timerFunction = setTimeout(() => {
      $promocodePopup.fadeIn();
      startTimer();
      $(document).off('click.timer keypress.timer');
    }, timeToShow);
  }
  setShowTime();

  $(document).on('click.timer keypress.timer', function() {
    clearTimeout(timerFunction);
    setShowTime();
  });

  $('.js-close-promocode-float').click(function() {
    $promocodePopup.stop(true, true).fadeOut();
  });

})();
