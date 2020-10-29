import { TABLET_WIDTH, LANDSCAPE_MOBILE_WIDTH, IS_TOUCH_DEVICE } from './globals';

(function() {

  const $table = $('.js-compare-table');

  if (!$table.length) return;

  let columnWidth = $table.find('th').outerWidth();
  let maxOffset = columnWidth * getDimensionColumns() - $table.outerWidth();

  $(window).resize(() => {
    columnWidth = $table.find('th').outerWidth();
    maxOffset = columnWidth * getDimensionColumns() - $table.outerWidth();
  });

  function getDimensionColumns() {
    let columns = 4;
    if ($(window).width() <= TABLET_WIDTH) {
      columns = 3;
    } else if ($(window).width() <= LANDSCAPE_MOBILE_WIDTH) {
      columns = 2;
    }
    return columns;
  }

  function checkForDisabled() {
    const currentOffset = parseInt($table.css('left')) || 0;
    if (currentOffset + columnWidth > 0) {
      $('.js-compare-prev').addClass('is-disabled');
    } else {
      $('.js-compare-prev').removeClass('is-disabled');
    }
    if (currentOffset - columnWidth < maxOffset) {
      $('.js-compare-next').addClass('is-disabled');
    } else {
      $('.js-compare-next').removeClass('is-disabled');
    }
  }

  checkForDisabled();

  $('.js-compare-prev').click(function() {
    const $button = $(this);
    if ($button.hasClass('is-busy')) return;
    const offset = $table.css('left') ? parseInt($table.css('left')) + columnWidth : columnWidth;
    if (offset <= 0) {
      $table.css('left', offset);
    }
    $button.addClass('is-busy');
    setTimeout(() => {
      checkForDisabled();
      $button.removeClass('is-busy');
    }, 600);
  });

  $('.js-compare-next').click(function() {
    const $button = $(this);
    if ($button.hasClass('is-busy')) return;
    const offset = $table.css('left') ? parseInt($table.css('left')) - columnWidth : -columnWidth;
    if (offset >= maxOffset) {
      $table.css('left', offset);
    }
    $button.addClass('is-busy');
    setTimeout(() => {
      checkForDisabled();
      $button.removeClass('is-busy');
    }, 600);
  });

  if (IS_TOUCH_DEVICE) {
    const hammerobject = new Hammer($table[0], {});
    hammerobject.on('swipeleft', function(e) {
      $('.js-compare-next').click();
    });
    hammerobject.on('swiperight', function(e) {
      $('.js-compare-prev').click();
    });
  }

  $('.js-params-toggler').change(function() {
    if ($(this).prop('checked')) {
      $table.find('tr:not(:first-child)').each(function() {
        const $row = $(this);
        const params = $.map($row.find('td'), (item) => {
          return $(item).text();
        });
        if (!arrayHasUniqueValues(params)) {
          $row.hide();
        }
      });
    } else {
      $table.find('tr').show();
    }
  });

  function arrayHasUniqueValues(array) {
    function onlyUnique(value, index, self) {
      return self.indexOf(value) === index;
    }

    const unique = array.filter(onlyUnique);

    return (unique.length != 1);
  }

})();
