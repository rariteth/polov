$('.js-tabs .tabs-nav li a').click(function(e) {
  e.preventDefault();

  const $this = $(this);
  const $panel = $($this.attr('href'));

  $this.closest('li').addClass('is-active').siblings().removeClass('is-active');
  $panel.closest('.tabs').find('.tabs-panel').removeClass('is-active').hide();
  $panel.fadeIn().addClass('is-active');
});

$(function() {
  $('.js-tabs').each(function() {
    $(this).find('.tabs-nav li:first a').click();
  });
});
