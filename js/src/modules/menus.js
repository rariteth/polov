import { $WINDOW, $BODY, IS_DESKTOP, IS_MOBILE, TABLET_WIDTH } from './globals.js';

const $menus = $('.js-menu');

if (IS_DESKTOP) {
  $menus.on('mouseenter.js-menu', 'li', function() {
    const $this = $(this);

    clearTimeout($this.data('unhoverTimeout'));

    if ($this.hasClass('has-dropdown')) {
      $this.data('hoverTimeout', setTimeout(() => { $this.addClass('is-hovered'); }, 200));
    } else {
      $this.addClass('is-hovered');
    }
  });

  $menus.on('mouseleave.js-menu', 'li', function() {
    const $this = $(this);

    clearTimeout($this.data('hoverTimeout'));

    $this.data('unhoverTimeout', setTimeout(() => { $this.removeClass('is-hovered'); }, 200));
  });
}

if (IS_MOBILE) {
  $menus.on('click.js-m-menu', 'a', function(e) {
    e.preventDefault();

    const $anchor = $(this);
    const $parent = $anchor.parent();
    const has_dropdown = $parent.hasClass('has-dropdown');
    const is_hovered = $parent.hasClass('is-hovered');
    const link = $anchor.attr('href');

    $parent.siblings().removeClass('is-hovered');

    if (!has_dropdown) {
      location.href = $anchor.attr('href');
    } else {
      if (is_hovered && link) {
        location.href = link;
      } else {
        $parent.toggleClass('is-hovered');
      }
    }
  });
}

$('.js-toggle-mobile-menu').click(function(e) {
  e.preventDefault();

  let opened_class = 'menu-is-opened';

  $BODY.toggleClass(opened_class);

  $('#mobile-menu .is-hovered').removeClass('is-hovered');

  if ($BODY.hasClass(opened_class)) {
    $BODY.on('click.close-menu', function(e) {
      let $target = $(e.target);

      if ( $target.closest('.mobile-menu').length || $target.hasClass('js-toggle-mobile-menu')) {
        // e.stopPropagation();
        return;
      }

      $BODY.removeClass(opened_class).off('click.close-menu');
    });
  } else {
    $BODY.removeClass(opened_class).off('click.close-menu');
  }
});

$('.js-toggle-header-menu').click(function(e) {
  e.preventDefault();

  let opened_class = 'is-active';
  let $parent = $(this).parent();

  $parent.toggleClass(opened_class);

  if ($parent.hasClass(opened_class)) {
    $BODY.on('click.close-header-menu', function(e) {
      let $target = $(e.target);

      if ($target.closest($parent).length || $target.hasClass('js-toggle-header-menu')) {
        e.stopPropagation();
        return false;
      }

      $parent.removeClass(opened_class);
      $BODY.off('click.close-header-menu');
    });
  } else {
    $parent.removeClass(opened_class);
    $BODY.off('click.close-header-menu');
  }
});

$(document).on('click', '.js-menu-back', function() {
  $(this).closest('.has-dropdown').removeClass('is-hovered');
});

$('.js-toggle-menu-item').click(function(e) {
  e.preventDefault();
  e.stopPropagation();

  $(this).closest('.has-dropdown').toggleClass('is-hovered');
});

$('.js-mobile-search .btn').click(function() {
  $(this).closest('form').submit();
});
