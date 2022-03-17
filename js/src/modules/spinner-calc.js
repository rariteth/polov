import { $DOCUMENT } from './globals.js';

function fixMinVal(value) {
  const min_value = $('.js-spinner-calc .inp').data('min-value')
  if (value < min_value) {
    value = min_value;
  }
  return value;
}

$DOCUMENT.on('mousedown.js-spinner-calc', '.js-spinner-calc-down, .js-spinner-calc-up', function() {
  let $spinner_control = $(this);
  let $input = $spinner_control.siblings('.inp');
  let step = $input.data('step') ? $input.data('step') : 1;
  let may_be_zero = $input.data('zero') ? $input.data('zero') : false;
  let min_value = $input.data('min-value') ? $input.data('min-value') : 1;
  let value = parseInt($input.val(), 10);
  let inc_timeout, inc_interval, dec_timeout, dec_interval;

  $spinner_control
    .on('mouseup.js-spinner-calc', clearAll)
    .on('mouseleave.js-spinner-calc', $spinner_control, clearAll);

  if ($spinner_control.hasClass('js-spinner-calc-down')) {
    decVal(); dec_timeout = setTimeout(() => {
      dec_interval = setInterval(decVal, 70);
    }, 300);
  }

  if ($spinner_control.hasClass('js-spinner-calc-up')) {
    incVal(); inc_timeout = setTimeout(() => {
      inc_interval = setInterval(incVal, 70);
    }, 300);
  }

  function incVal() {
    if ($.isMouseLoaderActive()) return;

    value = value + step;
    $input.val(value).change().trigger('input');
    $input[0].dispatchEvent(new Event('input'));
  }

  function decVal() {
    if ($.isMouseLoaderActive()) return;

    if (may_be_zero) {
      if (value >= step) {
        value = value - step;
        $input.val(value).change();
        $input[0].dispatchEvent(new Event('input'));
      }
    } else {
      if (value > step) {
        value = value - step;
        value = fixMinVal(value);
        $input.val(value).change();
        $input[0].dispatchEvent(new Event('input'));
      }
    }
  }

  function clearAll() {
    clearTimeout(dec_timeout); clearInterval(dec_interval);
    clearTimeout(inc_timeout); clearInterval(inc_interval);
  }
});

$DOCUMENT.on('keydown', '.js-spinner-calc .inp', function(e) {
  const $input = $(this);
  if (
    e.keyCode == 46 || e.keyCode == 8 || e.keyCode == 9 || e.keyCode == 27
    || (e.keyCode == 65 && e.ctrlKey === true)
    || (e.keyCode >= 35 && e.keyCode <= 39)
  ) {
    return;
  } else {
    if ((e.keyCode < 48 || e.keyCode > 57) && (e.keyCode < 96 || e.keyCode > 105)) {
      e.preventDefault();
    }
  }
});

// $DOCUMENT.on('keyup paste', '.js-spinner-calc .inp', function(e) {
//   const $input = $(this);
//   const may_be_zero = $input.data('zero') ? $input.data('zero') : false;

//   //$input.val().change();

// /*  if ($input.val() == 0 || $input.val() == '') {
//     if (!may_be_zero) {
//       $input.val(1).change();
//     } else {
//       $input.val(0).change();
//     }
//   }*/
// });


$DOCUMENT.on('change', '.js-spinner-calc .inp', function(e) {
  const valBefore = $('.js-spinner-calc .inp').val();
  const value = fixMinVal(valBefore);
  if (valBefore != value) {
    $('.js-spinner-calc .inp').val(value).change();
    $('.js-spinner-calc .inp').get(0).dispatchEvent(new Event('input'));
  }
});
