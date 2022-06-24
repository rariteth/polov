document.addEventListener('DOMContentLoaded', function() {
  let lazyloadImages;
  let imageObserver;
  let completed = false;

  if ('IntersectionObserver' in window) {
    lazyloadImages = document.querySelectorAll('.js-lazy-pic');
    imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          let image = entry.target;
          image.src = image.dataset.src;
          image.classList.remove('js-lazy-pic');
          imageObserver.unobserve(image);
        }
      });
    }, {
      rootMargin: '200px',
    });

    lazyloadImages.forEach((image) => {
      imageObserver.observe(image);
    });
  } else {
    let lazyloadThrottleTimeout;
    lazyloadImages = document.querySelectorAll('.js-lazy-pic');

    document.addEventListener('scroll', lazyload);
    window.addEventListener('resize', lazyload);
    window.addEventListener('orientationChange', lazyload);
  }

  function lazyload() {
    if (lazyloadThrottleTimeout) {
      clearTimeout(lazyloadThrottleTimeout);
    }

    lazyloadThrottleTimeout = setTimeout(() => {
      let scrollTop = window.pageYOffset;
      lazyloadImages.forEach(function(img) {
        if (img.offsetTop < (window.innerHeight + scrollTop)) {
          img.src = img.dataset.src;
          img.classList.remove('js-lazy-pic');
        }
      });
      if (lazyloadImages.length == 0) {
        document.removeEventListener('scroll', lazyload);
        window.removeEventListener('resize', lazyload);
        window.removeEventListener('orientationChange', lazyload);
        completed = true;
      }
    }, 20);
  }

  $(document).on('yiiListViewUpdated', () => { addImagesToObserver() });
  $('body').on('iasRender', () => { addImagesToObserver() });
  $(window).on('compareInit', () => { addImagesToObserver() });

  function addImagesToObserver() {
    lazyloadImages = document.querySelectorAll('.js-lazy-pic');
    if (imageObserver) {
      lazyloadImages.forEach((image) => {
        imageObserver.observe(image);
      });
    } else {
      if (completed) {
        document.addEventListener('scroll', lazyload);
        window.addEventListener('resize', lazyload);
        window.addEventListener('orientationChange', lazyload);
      }
    }
  }
});
