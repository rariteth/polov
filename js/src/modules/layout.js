$('.js-mosaic-reviews').each(function() {
  $(this).isotope({
    itemSelector: '.item',
    percentPosition: true,
    masonry: {
      columnWidth: '.grid-sizer',
      gutter: 30,
    },
  });
});
