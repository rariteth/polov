(function() {
  if ($('.product-card').length) {
    if (document.referrer.indexOf(window.location.host) == -1) return false;

    let $backButton = $('<li><a class="breadcrumbs--back">Назад</a></li>');

    $('.breadcrumbs').prepend($backButton);

    $backButton.click(() => window.history.back());
  }

  if ($('.auth-page').length) {
    if (document.referrer.indexOf(window.location.host) == -1) return false;

    let $backButton = $('<a class="auth-page--back-link">Назад</a></li>');

    $('.auth-page--header').prepend($backButton);

    $backButton.click(() => window.history.back());
  }
})();
