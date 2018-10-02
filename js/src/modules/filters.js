import { $DOCUMENT, $BODY, $WINDOW } from './globals';

$DOCUMENT.on('click', '.js-toggle-filter-group', function() {
  $(this).closest('fieldset').toggleClass('is-expanded');
});

$DOCUMENT.on('click', '.js-toggle-filter-list', function(e) {
  e.preventDefault();
  const $filterGroup = $(this).closest('.js-filter-group-body');
  $filterGroup.toggleClass('is-expanded');
  if (!$filterGroup.hasClass('is-expanded')) {
    $WINDOW.scrollTo($filterGroup, 200);
  }
});

$DOCUMENT.on('keyup paste', '.js-filter-search', function(e) {
  const $this = $(this);
  const $parent = $this.closest('.js-filter-group-body');
  const pattern = $this.val().toLowerCase();
  const $items = $this.closest('fieldset').find('.item');

  let $filteredItems = $items.toArray().filter((item) => {
    let $item = $(item).find('label').length ? $(item).find('label') : $(item).find('a');
    return $item.text().toLowerCase().includes(pattern);
  });

  $items.addClass('is-hidden');
  $filteredItems.forEach((item) => $(item).removeClass('is-hidden'));

  if (pattern.length > 0) {
    $parent.addClass('is-filtered');
  } else {
    $parent.removeClass('is-filtered');
  }
});

$DOCUMENT.on('click', '.js-show-mobile-filter', function() {
  let $filter = $('#filter-aside');

  $filter.stop(true, true).fadeIn();
});

$DOCUMENT.on('click', '.js-show-mobile-filter', function() {
  let $filter = $('#filter-aside');

  $filter.stop(true, true).fadeIn();
  $BODY.addClass('no-overflow');
});

$DOCUMENT.on('click', '.js-close-mobile-filter', function() {
  let $filter = $('#filter-aside');

  $filter.stop(true, true).fadeOut();
  $BODY.removeClass('no-overflow');
});
