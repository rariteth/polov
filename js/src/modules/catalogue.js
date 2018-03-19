import { $WINDOW } from './globals';

(() => {
  const $catalogue_page = $('.catalogue-page');

  if ($catalogue_page.length < 1) return;

  const $filter = $('.filter');
  const $catalogue_pre = $('.js-catalogue-pre');
  const $filter_scroll = $('.filter--scroll');

  function setFilterHeight() {
    const product_height = $catalogue_page.find('.vitrine .product').outerHeight();

    $filter.css({
      maxHeight: $catalogue_pre.height() + product_height * 3,
      marginBottom: -product_height * 3,
    });

    $filter_scroll.css('height', $filter.height());
  }

  $WINDOW.on('resize initFilter', () => setFilterHeight()).trigger('initFilter');

  $('.js-filter-scroll').perfectScrollbar({
    maxScrollbarLength: 300,
    wheelPropagation: true,
  });

  $('.js-collapsible-filter-group-trigger').click(function() {
    $(this).closest('.js-collapsible-filter-group').toggleClass('is-collapsed');
  });

  $('.js-toggle-short-filter').click(function() {
    $(this).closest('.js-short-filter-body').toggleClass('is-expanded');
  });

  $('.js-filter-price-slider').filterSlider();
})();

$('.js-toggle-catalogue-menu').click(function() {
  $(this).closest('.js-catalogue-menu-spoiler').toggleClass('is-expanded');
});
