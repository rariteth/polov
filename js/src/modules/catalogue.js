import { $WINDOW, $BODY } from './globals';

(() => {
  const $catalogue_page = $('.catalogue-page');

  if ($catalogue_page.length < 1) return;

  function setFilterHeight() {

    const $filter = $('.filter');
    const $catalogue_pre = $('.js-catalogue-pre');
    const $filter_scroll = $('.filter--scroll');

    const product_height = $catalogue_page.find('.vitrine .product').outerHeight();

    let calculated_height = $catalogue_pre.height() + product_height * 3;
    // let product_list_height = $('#product_list').height();
    let product_list_height = $('.vitrine').height() + $catalogue_pre.height();

    $filter.css({
      maxHeight: calculated_height < product_list_height ? calculated_height : product_list_height,
      marginBottom: calculated_height < product_list_height ? -product_height * 3 : -product_list_height,
    });

    $filter_scroll.css('height', $filter.height() - 30).perfectScrollbar('update'); // 30px margins
  }


  function initFilterCollapse() {
    $('.js-filter-scroll').perfectScrollbar({
      maxScrollbarLength: 300,
      wheelPropagation: true,
    });

    /*$('.js-collapsible-filter-group-trigger').click(function() {
      $(this).closest('.js-collapsible-filter-group').toggleClass('is-collapsed');
    });*/

    $('.js-toggle-short-filter').click(function() {
      $(this).closest('.js-short-filter-body').toggleClass('is-expanded');
    });
  }

  $WINDOW.on('resize initFilter yiiListViewUpdated', () => {
    initFilterCollapse();
    return setFilterHeight();
  }).trigger('initFilter');

})();

$('.js-toggle-catalogue-menu').click(function() {

  if( $('.js-catalog-menu-ajax-block').html() == '' )
  {
    $.post('catalog_menu/', {}, function(data) {
      $('.js-catalog-menu-ajax-block').html($('<div>'+data+'</div>').find('.js-catalog-menu-ajax-block').html());
    });
  }
  $(this).closest('.js-catalogue-menu-spoiler').toggleClass('is-expanded');
});

$BODY.on('click', '.js-show-mobile-filter', function() {
  let $filter = $('.filter');
  $filter.stop(true, true).fadeIn();
});

$BODY.on('click', '.js-hide-mobile-filter', function() {
  let $filter = $('.filter');
  $filter.stop(true, true).fadeOut();
});
