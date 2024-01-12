import { $DOCUMENT, IS_TOUCH_DEVICE } from './globals.js';

const OVERLAY_LOADER_DEFAULTS = {
  hideSelector: '.js-close-popup',
  fixedElements: '.js-fixed-element',
};

$DOCUMENT.on('click.overlay-open', '.js-overlay', function (e) {
  e.preventDefault();

  const $popup = $(this).attr('href');

  $.overlayLoader(true, {
    node: $popup,
    ...OVERLAY_LOADER_DEFAULTS,
  });
});

$('.js-call-popup').on('mouseenter', function() {
  $(this).find('.js-call-popup-content').addClass('shown');
});

$('.js-call-popup').on('mouseout', function() {
  $(this).find('.js-call-popup-content').removeClass('shown');
});

$('.js-call-popup-content').on('mouseenter mousemove', function() {
  $(this).find('.js-call-popup-content').addClass('shown');
})

$DOCUMENT.on('click.overlay-open', '.js-ajax-overlay, .js-ajax-page-form', function (e) {
  e.preventDefault();

  const $self = $(this);
  const $node = $($self.attr('href'));
  const replaceContainerId = $self.data('replase');
  const $allUpdate = $self.data('all-update');

  $.mouseLoader(true);

  function overlay($el) {
    if ($el.hasClass('js-ajax-overlay')) {
      $.overlayLoader(true, {
        node: $node,
        ...OVERLAY_LOADER_DEFAULTS,
      });
    }
  }

  if (replaceContainerId !== 'undefined' && ($('#' + replaceContainerId).html() == '' || $allUpdate == 1)) {
    $.ajax({
      type: $self.data('type'),
      url: $self.data('ajax-url'),
      data: _parseAjaxOverlayParams($self.data('ajax-params')),
      timeout: 10000,
      success(data) {
        $('#' + replaceContainerId).replaceWith($(`<div id="${replaceContainerId}">${data}</div>`));
        initPriceApp('#' + $node.find('.js-card-price-app').attr('id'));
        overlay($self);
        $.mouseLoader(false);
        setTimeout(() => {
          $(window).trigger('ajaxPopupLoaded');
        }, 350);
      },
      error(data) { },
    });
  } else {
    overlay($self);
    $.mouseLoader(false);
  }
});


function _parseAjaxOverlayParams(str) {

  if (str == undefined || str == '')
    return {};

  if (typeof str === 'object')
    return str;

  var jsonParams = JSON.parse(str);
  if (jsonParams)
    return jsonParams;

  const obj = {};
  const array = str.split('&');

  array.forEach(function (value) {
    const _a = value.split('=');
    obj[_a[0]] = _a[1];
  });

  return obj;
}

// Autofocus
$DOCUMENT.on('overlayLoaderShow', (e, $node) => {
  $node.find('.js-autofocus-inp').focus();
});


// Tooltips
$(function () {
  // $(document).tooltip({
  //   items: '.text-hint',
  //   position: { my: 'left top', at: 'left+30 top', collision: 'flipfit' },
  //   content: function() {
  //     const $element = $(this);
  //     const $content = $element.find('.text-hint__content').clone().html();
  //     return $content;
  //   },
  // });

  $(document).on('click', '.text-hint, .hint-anchor', function (e) {
    e.stopPropagation();

    if (IS_TOUCH_DEVICE) {
      if ($(this).find('.data-hint-content').length) {
        const $hintOrigin = $(this).find('.data-hint-content');
        $hintOrigin.append($hintOrigin.data('content')).removeClass('data-hint-content');
      }
      $(this).toggleClass('is-hovered');
    }
  });

  if (IS_TOUCH_DEVICE) {
    $(document).on('click', '.text-hint .hint-content, .hint-anchor .hint-content', function (e) {
      e.stopPropagation();
    });
  }

  if (!IS_TOUCH_DEVICE) {
    tippy.delegate('body', {
      target: '.text-hint:not([data-tooltip-on-click]), .hint-anchor:not([data-tooltip-on-click])',
      appendTo: () => document.body,
      trigger: 'mouseenter focus',
      content: (reference) => {
        if ($(reference).find('.data-hint-content').length) {
          const $hintOrigin = $(reference).find('.data-hint-content');
          return $hintOrigin.clone().append($hintOrigin.data('content')).html();
        }

        return $(reference).find('.text-hint__content').length ?
          $(reference).find('.text-hint__content').clone().html() : $(reference).find('.hint-content').clone().html();
      },
      allowHTML: true,
      interactive: true,
      touch: false,
      onTrigger(instance, event) {
        event.stopPropagation();
      },
      onUntrigger(instance, event) {
        event.stopPropagation();
      },
      popperOptions: {
        strategy: 'fixed',
        modifiers: [
          {
            name: 'flip',
            options: {
              fallbackPlacements: ['bottom', 'right'],
            },
          },
          {
            name: 'preventOverflow',
            options: {
              altAxis: true,
              tether: false,
            },
          },
        ],
      },
    });

    tippy.delegate('body', {
      target: '.text-hint[data-tooltip-on-click], .hint-anchor[data-tooltip-on-click]',
      appendTo: () => document.body,
      trigger: 'click',
      content: (reference) => {
        if ($(reference).find('.data-hint-content').length) {
          const $hintOrigin = $(reference).find('.data-hint-content');
          return $hintOrigin.clone().append($hintOrigin.data('content')).html();
        }

        return $(reference).find('.text-hint__content').length ?
          $(reference).find('.text-hint__content').clone().html() : $(reference).find('.hint-content').clone().html();
      },
      allowHTML: true,
      interactive: true,
      touch: false,
      onTrigger(instance, event) {
        event.stopPropagation();
      },
      onUntrigger(instance, event) {
        event.stopPropagation();
      },
      popperOptions: {
        strategy: 'fixed',
        modifiers: [
          {
            name: 'flip',
            options: {
              fallbackPlacements: ['bottom', 'right'],
            },
          },
          {
            name: 'preventOverflow',
            options: {
              altAxis: true,
              tether: false,
            },
          },
        ],
      },
    });
  }



  // $(document).tooltip({
  //   items: '.hint-anchor',
  //   position: { my: 'left top', at: 'right top', collision: 'flipfit' },
  //   classes: {
  //     'ui-tooltip': 'hint-content'
  //   },
  //   content: function() {
  //     const $element = $(this);
  //     const $content = $element.find('.hint-content').clone().html();
  //     return $content;
  //   },
  // });

  // if (IS_TOUCH_DEVICE) {
  //   $(document).tooltip('disable');
  // }

  // $(window).resize(function() {
  //   if (window.matchMedia('(pointer: coarse)').matches) {
  //     $(document).tooltip('disable');
  //   } else {
  //     $(document).tooltip('enable');
  //   }
  // });
});

// Попап с отзывами

$DOCUMENT.on('click.overlay-open', '.js-reviews-list__read-more', function clickHandler(e) {
  e.preventDefault();

  const $popup = $(this).attr('href');
  const $reviewName = $(this).closest('.item').find('.js-name').text();
  const $reviewDate = $(this).closest('.item').find('.js-date').text();
  const $reviewText = $(this).closest('.item').find('.js-text').text();

  $($popup).find('.js-name').text($reviewName);
  $($popup).find('.js-date').text($reviewDate);
  $($popup).find('.js-text').text($reviewText);
});
