import { $DOCUMENT } from './globals';

// Selectric
// ---------

$DOCUMENT.on('initSelectric yiiListViewUpdated', () => {
  $('select').selectric({
    disableOnMobile: false,
    nativeOnMobile: true,
  });
}).trigger('initSelectric');


// Checkboxes
// ----------

$('.js-checkbox input').on('change initCheckboxes', function() {
  const $inp = $(this);
  const $label = $inp.closest('.js-checkbox');

  if ($inp.prop('checked')) {
    $label.addClass('is-checked');
  } else {
    $label.removeClass('is-checked');
  }
}).trigger('initCheckboxes');


// Radio buttons
// -------------

$('.js-radio input').on('change initRadio', function() {
  const $inp = $(this);
  const $group = $('[name="' + $inp.attr('name') + '"]');
  const $labels = $group.closest('.js-radio');
  const $selected_item = $labels.find('input').filter(':checked').closest('.js-radio');

  $labels.removeClass('is-checked');
  $selected_item.addClass('is-checked');
}).trigger('initRadio');


// Textarea autosize
// -----------------

autosize($('textarea'));


// Fileinputs
// ----------

$('.js-fileinput input').change(function() {
  $(this).closest('.js-fileinput').parent().find('.js-fileinput-filename').text($(this).val());
});
