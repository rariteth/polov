import { IS_MOBILE_WIDTH } from './helpers';

$(function() {
  const $chatHead = $('.chat--caption');
  const $chatBody = $('.chat--body');

  if (!$chatBody.length) return;

  if (!IS_MOBILE_WIDTH()) {
    $chatBody.perfectScrollbar();

    // if ($chatBody[0].scrollTop + $chatBody[0].clientHeight === $chatBody[0].scrollHeight) {
    $chatBody[0].scrollTop = $chatBody[0].scrollHeight;
    // }
  } else {
    $chatHead.click(function() {
      $(this).closest('.chat').toggleClass('is-expanded');
    });
  }
});
