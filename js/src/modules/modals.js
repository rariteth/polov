import { $DOCUMENT, IS_TOUCH_DEVICE } from './globals.js';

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


// Tooltips
$(function() {
  // $(document).tooltip({
  //   items: '.text-hint',
  //   position: { my: 'left top', at: 'left+30 top', collision: 'flipfit' },
  //   content: function() {
  //     const $element = $(this);
  //     const $content = $element.find('.text-hint__content').clone().html();
  //     return $content;
  //   },
  // });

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

  $(document).tooltip({
    items: '.hint-anchor',
    position: { my: 'left top', at: 'right top', collision: 'flipfit' },
    classes: {
      'ui-tooltip': 'hint-content'
    },
    content: function() {
      const $element = $(this);
      const $content = $element.find('.hint-content').clone().html();
      return $content;
    },
  });

  if (IS_TOUCH_DEVICE) {
    $(document).tooltip('disable');
  }

  $(window).resize(function() {
    if (window.matchMedia('(pointer: coarse)').matches) {
      $(document).tooltip('disable');
    } else {
      $(document).tooltip('enable');
    }
  });
});
