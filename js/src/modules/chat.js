import { IS_MOBILE_WIDTH } from './helpers';
import Chat from './widgets/chat';

$(function() {
  const $chatHead = $('.chat--caption');
  const $chatBody = $('.chat--body');

  if (!$chatBody.length) return;

  const chat = new Chat();

  if (!IS_MOBILE_WIDTH()) {
    $chatBody.perfectScrollbar();

    // if ($chatBody[0].scrollTop + $chatBody[0].clientHeight === $chatBody[0].scrollHeight) {
    // $chatBody[0].scrollTop = $chatBody[0].scrollHeight;
    // }
  } else {
    $chatHead.click(function() {
      $(this).closest('.chat').toggleClass('is-expanded');
    });
  }

  $('.js-ready-answer').change(function() {
    $('.chat--input').text($(this).val());
  });
});
