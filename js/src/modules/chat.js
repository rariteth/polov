$(function() {
  const $chatBody = $('.chat--body');

  if (!$chatBody.length) return;

  $chatBody.perfectScrollbar();

  // if ($chatBody[0].scrollTop + $chatBody[0].clientHeight === $chatBody[0].scrollHeight) {
  $chatBody[0].scrollTop = $chatBody[0].scrollHeight;
  // }
});
