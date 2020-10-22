const $backLink = $('.js-history-back');

if ($backLink.length) {
  if (document.referrer == '') {
    $backLink.css('visibility', 'hidden');
  } else {
    $backLink.click(() => {
      window.history.back();
    });
  }
}
