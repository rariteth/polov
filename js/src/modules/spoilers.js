import { IS_MOBILE_WIDTH } from './helpers';

$('.js-spoiler-anchor').click(function() {
  $(this).closest('.js-spoiler').toggleClass('is-collapsed');
});

$('.js-mobile-spoiler-anchor').click(function() {
  if (!IS_MOBILE_WIDTH()) return;
  $(this).closest('.js-mobile-spoiler').toggleClass('is-collapsed');
});

$('.js-popup-spoiler-trigger').click(function(e) {
  $(this).closest('.js-popup-spoiler').toggleClass('is-expanded');
});
