import { $DOCUMENT } from './globals.js';
import { $BODY } from './globals.js';

// Selectric
// ---------

$DOCUMENT.on('initSelectric yiiListViewUpdated', () => {
  $('select:not(.js-init-later)').selectric({
    disableOnMobile: false,
    nativeOnMobile: true,
  });
}).trigger('initSelectric');


// Checkboxes
// ----------

$BODY.on('change initCheckboxes', '.js-checkbox input', function(event) {
  var $inp = $(event.target);
  var $label = $inp.closest('.js-checkbox');

  if ($inp.prop('checked')) {
    $label.addClass('is-checked');
  } else {
    $label.removeClass('is-checked');
  }

  if ($inp.prop('disabled')) {
    $label.addClass('is-disabled');
  }
});
$('.js-checkbox input').trigger('initCheckboxes');


// Radio buttons
// -------------

$BODY.on('change initRadio', '.js-radio input', function(event) {
  const $inp = $(event.target);
  const $label = $inp.closest('.js-radio');
  const $group = $('[name="' + $inp.attr('name') + '"]');
  const $labels = $group.closest('.js-radio');
  const $selected_item = $labels.find('input').filter(':checked').closest('.js-radio');

  $labels.removeClass('is-checked');
  $selected_item.addClass('is-checked');

  if ($inp.prop('disabled')) {
    $label.addClass('is-disabled');
  }
});
$('.js-radio input').trigger('initRadio');


// Textarea autosize
// -----------------

$(function() {
  autosize($('textarea'));
});


// Fileinputs
// ----------

$BODY.on('change', '.js-fileinput input', function(event) {
    console.log(event);
  $(event.target).closest('.js-fileinput').parent().find('.js-fileinput-filename').text($(this).val());
});


$('.js-select-service').click(function() {
  const service = $(this).data('service');
  const $select = $('.js-services-list');

  $select.find(`option[value="${service}"]`).prop('selected', true).change();
  $select.selectric('refresh');
});


$(document).on('click', '.js-toggle-mobile-filters', function(e) {
  e.preventDefault();

  let opened_class = 'filter-is-opened';

  $BODY.toggleClass(opened_class);

  // if ($('html').hasClass('uniloader-overlay-html')) {
  //   $.overlayLoader(false);
  // } else {
  //   $.overlayLoader(true, {
  //     node: '#filter-aside',
  //     hideSelector: '.js-close-popup',
  //     fixedElements: '.js-fixed-element',
  //   });
  // }
});

(() => {

  const $searchBlock = $('#search-popup');
  const $searchForm = $searchBlock.find('form');
  const $searchInput = $searchForm.find('.inp');
  const $searchButton = $searchForm.find('.clear-btn');
  const touchedClass = 'is-touched';
  
  $searchInput.on('keyup paste change', function() {
    if ($searchInput.val() == '') {
      $searchInput.removeClass(touchedClass);
      return;
    }
    $searchInput.addClass(touchedClass);
  });
  
  $searchForm.on('reset', () => {
    setTimeout(() => { $searchInput.trigger('change'); }, 0);
  });

})();
