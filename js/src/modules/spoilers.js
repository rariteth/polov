import { IS_LANDSCAPE_MOBILE_WIDTH, IS_SMALL_MOBILE_WIDTH } from './helpers';

$(function() {

  $('.js-spoiler').each(function() {
    const $this = $(this);
    $(window).on('spoilersInit resize', function() {
      const isExpanded = $this.hasClass('is-expanded');
      const isInsideHiddenTab = $this.closest('.tabs-panel:not(.is-active)').length;
      const isInsideCollapsedSpoiler = $this.closest('.js-spoiler:not(.is-expanded)').length;
      const isInsideFilter = $this.closest('#filter-aside').length;
      const $el = $this.find('.js-spoiler-body').first();
      const el = $el[0];
      $('.js-spoiler-body').each(function() {
        $(this)[0].style.setProperty('transition', 'none');
        $(this).find('ul').addClass('is-expanded-for-calc');
      });
      if (!isExpanded) $this.addClass('is-expanded-for-calc');
      if (isInsideCollapsedSpoiler) $this.closest('.js-spoiler').addClass('is-expanded');
      if (isInsideHiddenTab) $this.closest('.tabs-panel').addClass('is-active');
      if (isInsideFilter) $this.closest('.catalogue-page__aside')[0].style.setProperty('display', 'block');
      el.style.setProperty('--max-height', '');
      el.style.setProperty('--max-height', $el.outerHeight() + 'px');
      if (!isExpanded) $this.removeClass('is-expanded-for-calc');
      if (isInsideCollapsedSpoiler) $this.closest('.js-spoiler').removeClass('is-expanded');
      if (isInsideHiddenTab) $this.closest('.tabs-panel').removeClass('is-active');
      if (isInsideFilter) $this.closest('.catalogue-page__aside')[0].style.setProperty('display', '');
      $('.js-spoiler-body').each(function() {
        $(this)[0].style.setProperty('transition', '');
        $(this).find('ul').removeClass('is-expanded-for-calc');
      });
    });

    if ($this.hasClass('js-save-spoiler-state')) {
      if (localStorage.getItem('SPOILER_STATE_' + $this.attr('id')) == 'true') {
        $this.addClass('is-expanded');
      }
    }
  });
  setTimeout(() => {
    $(window).trigger('spoilersInit');
  }, 0);

  $(document).on('click', '.js-toggle-spoiler', function() {
    const $this = $(this);
    const $spoiler = $this.closest('.js-spoiler');
    const scrollAfter = $this.hasClass('js-scroll-to-closed-spoiler');
    const saveState = $spoiler.hasClass('js-save-spoiler-state');
    $spoiler.toggleClass('is-expanded');
    if (scrollAfter && !$spoiler.hasClass('is-expanded')) {
      $(window).scrollTo($spoiler, { duration: 200, offset: -180 });
    }
    setTimeout(() => { $(window).trigger('spoilerToggled'); }, 250);
    if (saveState) {
      localStorage.setItem('SPOILER_STATE_' + $spoiler.attr('id'), $spoiler.hasClass('is-expanded'));
    }
  });

  $('.js-toggle-mobile-spoiler').click(function() {
    if (!IS_LANDSCAPE_MOBILE_WIDTH()) return;
    $(this).closest('.js-spoiler').toggleClass('is-expanded');
    setTimeout(() => { $(window).trigger('spoilerToggled'); }, 250);
  });

  $(document).on('click', '.js-toggle-share-socials', function() {
    const $shareBlock = $(this).parent();
    $shareBlock.toggleClass('is-active');
    if ($shareBlock.hasClass('is-active')) {
      $('body').on('click.close-sharing', function(e) {
        let $target = $(e.target);
        if ($target.closest('.js-share-block').length) {
          e.stopPropagation();
          return false;
        }
        $shareBlock.removeClass('is-active');
        $('body').off('click.close-sharing');
      });
    } else {
      $shareBlock.removeClass('is-active');
      $('body').off('click.close-sharing');
    }
  });

  $(document).on('click', '.js-toggle-filter-list', function(e) {
    e.preventDefault();
    e.stopPropagation();

    const $spoiler = $(this).closest('.js-spoiler');

    $(this).parent().find('ul').toggleClass('is-expanded');

    localStorage.setItem('SPOILER_STATE_UL' + $spoiler.attr('id'), $spoiler.hasClass('is-expanded'));
  });

  $('.js-toggle-filter-list').each(function() {
    const $spoiler = $(this).closest('.js-spoiler');
    const $ul = $spoiler.find('ul');
    if (localStorage.getItem('SPOILER_STATE_UL' + $spoiler.attr('id')) == 'true') {
      $ul.addClass('is-expanded');
    }
  });

  $('.js-toggle-all-params').click(function(e) {
    e.preventDefault();

    $(this).prev().toggleClass('is-expanded');

    if (IS_SMALL_MOBILE_WIDTH() && $(this).prev().hasClass('is-expanded')) {
      $(window).scrollTo($(this).prev(), { duration: 0, offset: -$('.header').height() });
    }
  });

});
