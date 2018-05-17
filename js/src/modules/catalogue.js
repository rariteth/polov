import { $DOCUMENT } from './globals';
import { IS_SMALL_MOBILE_WIDTH } from './helpers';

$('.js-toggle-mobile-description').click(function() {
  $(this).prev().addClass('is-expanded');
});

(function() {
  const STORAGE_KEY = 'SHOW_COLLECTIONS';

  $('.js-toggle-collections-list').click(function() {
    const $collections = $(this).closest('.collections');

    $collections.toggleClass('is-expanded');

    if ( $collections.hasClass('is-expanded') ) {
      localStorage.setItem(STORAGE_KEY, true);
    } else {
      localStorage.setItem(STORAGE_KEY, false);
    }
  });

  $('.collections').each(function() {
    let showCollections = localStorage.getItem(STORAGE_KEY);

    if (showCollections == 'true') {
      $(this).addClass('is-expanded');
    }
  });
})();

$('.js-toggle-mobile-collections-sorting').click(function() {
  $('#collections-sorting').stop(true, true).fadeToggle();
});

if (IS_SMALL_MOBILE_WIDTH()) {
  $DOCUMENT.on('click', '.js-alphabet-filter-letter', function() {
    $('#collections-sorting').stop(true, true).fadeOut();
  });

  $DOCUMENT.on('change', '#collections-sorting select', function() {
    $('#collections-sorting').stop(true, true).fadeOut();
  });
}
