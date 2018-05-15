$('.js-slideshow').each(function() {
  const $this = $(this);

  $this.slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 7500,
    dots: true,
    arrows: false,
  });
});
