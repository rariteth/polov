import { $DOCUMENT } from './globals';
import { IS_MOBILE_WIDTH } from './helpers';

// Open popup
$DOCUMENT.on('click.overlay-open', '.js-overlay', function(e) {
  e.preventDefault();

  const $popup = $(this).attr('href');

  $.overlayLoader(true, {
    node: $popup,
    hideSelector: '.js-close-popup',
    fixedElements: '.js-fixed-element',
  });
});

// Autofocus
$DOCUMENT.on('overlayLoaderShow', (e, $node) => {
  $node.find('.js-autofocus-inp').focus();
});

// Geolocation popup
$(function() {
  const STORAGE_KEY = 'USER_CITY';
  let saved_city = localStorage.getItem(STORAGE_KEY);
  const $cities_popup = $('#city-popup');
  const $anchor = $('.js-header-city');
  const $cities_list = $('.js-cities-list');
  const $selected_city = $('.js-apply-city');
  const $city_form = $('.js-city-form');
  const $delivery_city = $('.js-change-delivery-city');

  if (!IS_MOBILE_WIDTH()) {
    if (!saved_city) {
      const $geolocation_popup = $('#city-confirm-popup');
      let popup_width = $geolocation_popup.outerWidth();

      $geolocation_popup.css({
        left: $anchor.position().left - popup_width / 2,
      });
      $geolocation_popup.fadeIn();

      $geolocation_popup.find('.js-save-city').click(function() {

        confirmCity(function(data) {
          localStorage.setItem(STORAGE_KEY, $anchor.text());
        });

        $geolocation_popup.fadeOut();
      });

      $geolocation_popup.find('.js-change-city').click(function() {
        $geolocation_popup.fadeOut();
        showCityPopup();
      });
    }
  }

  $selected_city.on('click', function(e) {
    e.preventDefault();
    selectCityByAddress($(this).text());
  });

  $city_form.on('submit', function(e) {
    e.preventDefault();
    selectCityByAddress($('#address').val());
  });

  $anchor.click(function(e) {
    showCityPopup();
  });

  $delivery_city.click(function(e) {
    showCityPopup();
  });

  function selectCityByAddress(address) {
    $.mouseLoader(true);
    $.post('location/address/', {'address' : address}, function(data) {
      location.reload();
    });
  }

  function confirmCity(callback) {
    $.post('location/confirm/', {}, callback);
  }

  function showCityPopup() {
    $.overlayLoader(true, {
      node: $cities_popup,
      onShow: () => {
        $cities_list.height(calcCitiesListHeight());
      },
      hideSelector: '.js-close-popup',
      fixedElements: '.js-fixed-element',
    });
  }

  function calcCitiesListHeight() {
    let $items = $cities_list.find('.item');
    let item_height = $items.height() + parseInt($items.css('marginTop'), 10)
                      + parseInt($items.css('marginBottom'), 10);
    let rows = Math.floor($items.length / 3);

    return rows * item_height;
  }
});
