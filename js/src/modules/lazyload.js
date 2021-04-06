$(function() {
  $(document).on('yiiListViewUpdated lazyPicsInit', function() {
    $('.js-lazy-pic').unveil(200);
  }).trigger('lazyPicsInit');
  $('body').on('iasRender', function() {
    $('.js-lazy-pic').unveil(200);
  });
});
