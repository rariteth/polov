import { $BODY, IS_DESKTOP, IS_MOBILE } from './globals';

const $menus = $('.js-menu');

if (IS_DESKTOP) {
  $menus.on('mouseenter.js-menu', 'li', function() {
    const $this = $(this);

    clearTimeout($this.data('hoverTimeout'));
    $this.addClass('is-hovered');
  });

  $menus.on('mouseleave.js-menu', 'li', function() {
    const $this = $(this);

    $this.data('hoverTimeout', setTimeout(() => { $this.removeClass('is-hovered'); }, 200));
  });
}

if (IS_MOBILE) {
  $menus.on('click.js-m-menu', 'a', function(e) {
    e.preventDefault();

    const $anchor = $(this);
    const $parent = $anchor.parent();
    const has_dropdown = $parent.hasClass('has-dropdown');
    const is_hovered = $parent.hasClass('is-hovered');

    $parent.siblings().removeClass('is-hovered');

    if (!has_dropdown) {
      location.href = $anchor.attr('href');
    } else {
      if (is_hovered) {
        location.href = $anchor.attr('href');
      } else {
        $parent.addClass('is-hovered');
      }
    }
  });
}

$('.js-header-menu .js-first-level-anchor').on('mouseenter.js-header-menu', function() {
  const $anchor = $(this);
  const $parent = $anchor.parent();
  const $child = $anchor.find('> ul');

  $child.css('maxHeight', 'none');

  let max_height = Math.max($parent.height(), $child.height());

  $parent.add($child).height(max_height);
}).on('mouseleave.js-header-menu', function() {
  const $anchor = $(this);
  const $parent = $anchor.parent();
  const $child = $anchor.find('> ul');

  $parent.css('height', 'auto');
  $child.css('maxHeight', '100%');
});

$('.js-toggle-mobile-menu').click(() => {
  $BODY.toggleClass('mobile-menu-is-opened');
  $('#mobile-menu .js-menu .is-hovered').removeClass('is-hovered');
});


$('.js-popular-brands-menu').each(function() {
  const $menu = $(this);
  const $items = $menu.find('li');
  const $parent_menu = $menu.closest('li');
  const COLUMNS = 3;
  let items_per_column = Math.ceil($items.length / COLUMNS);

  $parent_menu.addClass('is-active');
  let menu_height = items_per_column * $items.outerHeight();
  $parent_menu.removeClass('is-active');

  $menu.height(menu_height);
});


$('.js-brands-menu .js-item-trigger').click(function() {
  $(this).closest('li').toggleClass('is-active').siblings().removeClass('is-active');

  $BODY.on('click.close-brands-menu', function(e) {
    if ($(e.target).closest('.js-item-trigger').length || $(e.target).closest('.item--details').length ) {
      e.stopPropagation();
      return;
    }
    $('.js-brands-menu li.is-active').removeClass('is-active');
    $BODY.off('click.close-brands-menu');
  });
});


$('.js-toggle-mobile-info').click(function() {
  $(this).toggleClass('is-active').next().stop(true, true).fadeToggle();
});
