(function() { 'use strict';

  // Const
  // -----
  window.SMALL_MOBILE_WIDTH = 480;
  window.MOBILE_WIDTH = 800;
  window.TABLET_WIDTH = 1024;
  window.SMALL_NOTEBOOK_WIDTH = 1200;
  window.NOTEBOOK_WIDTH = 1400;
  window.HEADER_HEIGHT = $('.header').height();

  // selectors
  window.$WINDOW = $(window);
  window.$DOCUMENT = $(document);
  window.$HTML = $(document.documentElement);
  window.$BODY = $(document.body);

  // tosrus default settings
  window.TOSRUS_DEFAULTS = {
    buttons: {
      next: true,
      prev: true
    },

    keys: {
      prev: 37,
      next: 39,
      close: 27
    },

    wrapper: {
      onClick: 'close'
    }
  };


  // Helpers
  // -------

  window.WINDOW_WIDTH = window.innerWidth || $WINDOW.width();
  window.WINDOW_HEIGHT = $WINDOW.height();
  $WINDOW.resize(function() {
    WINDOW_WIDTH = window.innerWidth || $WINDOW.width();
    WINDOW_HEIGHT = $WINDOW.height();
  });

  window.IS_DESKTOP_WIDTH = function() {
    return WINDOW_WIDTH > NOTEBOOK_WIDTH;
  };

  window.IS_NOTEBOOK_WIDTH = function() {
    return ( WINDOW_WIDTH > SMALL_NOTEBOOK_WIDTH && WINDOW_WIDTH <= NOTEBOOK_WIDTH );
  };

  window.IS_SMALL_NOTEBOOK_WIDTH = function() {
    return ( WINDOW_WIDTH > TABLET_WIDTH && WINDOW_WIDTH <= SMALL_NOTEBOOK_WIDTH );
  };

  window.IS_TABLET_WIDTH = function() {
    return ( WINDOW_WIDTH > MOBILE_WIDTH && WINDOW_WIDTH <= TABLET_WIDTH );
  };

  window.IS_MOBILE_WIDTH = function() {
    return WINDOW_WIDTH <= MOBILE_WIDTH;
  };

  window.IS_SMALL_MOBILE_WIDTH = function() {
    return WINDOW_WIDTH <= SMALL_MOBILE_WIDTH;
  };
  window.IS_TOUCH_DEVICE = 'ontouchstart' in document;


  // Masked input
  // ------------

  $('input[type="date"]').attr('type', 'text');

  // Phone
  $('input[type="tel"]').mask('+7 (999) 999-99-99', {
    autoclear: false
  });

  // Date
  $('.js-date-mask').mask('99/99/9999', {
    placeholder: 'дд.мм.гггг',
    autoclear: false
  });

  // Time
  $('.js-time-mask').mask('99:99', {
    placeholder: 'чч:мм',
    autoclear: false
  });


  // Spinners
  // --------

  $BODY.on('mousedown.spinner', '.spinner-down, .spinner-up', function() {
    var $spinnerControl = $(this),
        $input = $spinnerControl.siblings('.inp'),
        incTimeout, incInterval, decTimeout, decInterval;

    $spinnerControl
      .on('mouseup.spinner', clearAll)
      .on('mouseleave.spinner', $spinnerControl, clearAll);

    if ( $spinnerControl.hasClass('spinner-down') ) {
      decVal(); decTimeout = setTimeout(function() {
        decInterval = setInterval(decVal, 70);
      }, 300);
    }

    if ( $spinnerControl.hasClass('spinner-up') ) {
      incVal(); incTimeout = setTimeout(function() {
        incInterval = setInterval(incVal, 70);
      }, 300);
    }

    function incVal() {
      if( $.isMouseLoaderActive() )
        return;

      $input.val(parseInt($input.val()) + 1).change();
    }

    function decVal() {
      if( $.isMouseLoaderActive() )
        return;

      if (parseInt($spinnerControl.siblings('.inp').val()) > 1) {
        $input.val(parseInt($input.val()) - 1).change();
      }
    }

    function clearAll() {
      clearTimeout(decTimeout); clearInterval(decInterval);
      clearTimeout(incTimeout); clearInterval(incInterval);
    }
  });

  // Overlay loader
  // --------------

  var disableScrolling = function() {
    $WINDOW.on('scroll.disableScroll', function() {
      $WINDOW.scrollTo( document.body.scrollTop );
    });
  };

  var enableScrolling = function() {
    $WINDOW.off('scroll.disableScroll');
  };

  // open popup
  $BODY.on('click.overlay-open', '.js-overlay', function(e) {
    e.preventDefault();
    $.overlayLoader(true, {
      node: $($(this).attr('href')),
      onShow: disableScrolling(),
      onHide: enableScrolling
    });
  });

  // autofocus
  $DOCUMENT.on('overlayLoaderShow', function(e, $node) {
    $node.find('.js-autofocus-inp').focus();
  });

  // close popup
  $DOCUMENT.on('click.overlay-close', '.js-popup-close', function(e) {
    e.preventDefault();
    $.overlayLoader(false, $(this).closest('.js-popup'));
  });

  // popups with ajax content
  $DOCUMENT.on('click.overlay-open', '.js-ajax-overlay', function(e) {
    e.preventDefault();

    var $self = $(this);
    var $node = $($self.attr('href'));

    $.overlayLoader(true, {
      node: $node,
      onShow: disableScrolling(),
      onHide: enableScrolling
    });

    $.ajax({
      type: $self.data('type'),
      url: $self.data('ajax-url'),
      data: _parseAjaxOverlayParams($self.data('ajax-params')),
      timeout: 10000,

      success: function(data) {
        $node.find('.js-ajax-data').html(data);
      },

      error: function(data) {
        if ( $node.hasClass('delivery-calc-popup') ) {
          var $errorText = $('<div class="text-container text-center" style="margin-top: 20px"><p>К сожалению, в автоматическом режиме не удалось рассчитать стоимость доставки.</p><p>Позвоните нам по телефону 8 (800) 100-05-03 и мы вам рассчитаем точную стоимость</p></div>');
          $node.find('.js-ajax-data').html( $errorText );
        }
      }
    });
  });

  var updateTooltipsData = function() {
    $('.data-tooltip').each(function() {
      var $tooltip = $(this).find('.tooltip');
      $tooltip.html( $tooltip.data('tooltip') );

      if ( IS_MOBILE_WIDTH() ) {
        $tooltip.append( $('<div class="popup--close js-popup-close"></div>') );
      }
    });
  }

  $(function() {
    updateTooltipsData();
  });

  $DOCUMENT.on('yiiListViewUpdated argillaFilterUpdated', function() {
    updateTooltipsData();
  });

  if ( IS_MOBILE_WIDTH() ) {
    // $('.css-tooltip.tooltip-inside').each(function() {
      $('.css-tooltip').each(function() {
      var $this = $(this),
          $node = $this.find('.tooltip').addClass('popup');

      $node.append( $('<div class="popup--close js-popup-close"></div>') );

      $this.click(function() {
        $.overlayLoader(true, {
          node: $node,
          onShow: disableScrolling(),
          onHide: function() {
            $this.append( $node.detach() );
            enableScrolling();
          }
        });
      });
    });
  }

  function _parseAjaxOverlayParams(str) {
    var obj = {};
    var array = str.split('&');

    array.forEach(function(value) {
      var _a = value.split('=');
      obj[_a[0]] = _a[1];
    });

    return obj;
  }


  // Selectric
  // ---------

  // init selectric
  var disableSelectricOnMobile = IS_MOBILE_WIDTH() ? true : false;

  $DOCUMENT.on('initSelectric yiiListViewUpdated argillaFilterUpdated', function() {
    $('select').selectric({
      disableOnMobile: disableSelectricOnMobile
    });
  }).trigger('initSelectric');

  $DOCUMENT.on('yiiListViewUpdated', function() {
    var $products = $('#product_list');
    if ( $products.length ) {
      $WINDOW.scrollTo( $products, { duration: 200, offset: -15 } );
    }

    $('.js-lazy-load-img').unveil(200);
  });

  $DOCUMENT.on('iasRender tabsInit', function() {
    setTimeout(function() {
      $('.js-lazy-load-img').unveil(200);
    }, 100);
  });


  $('.js-lazy-load-img').unveil(200);

  if ( IS_MOBILE_WIDTH() ) {
    $('.js-lazy-load-img').trigger('unveil');
  }


  // Scroll to
  // ---------

  $DOCUMENT.on('click.scroll-to', '.js-scroll-to', function(e) {
    e.preventDefault();

    var $lnk = $(this);
    var $elemToScroll = $($lnk.attr('href'));
    var speed = $lnk.data('speed') || 150;
    var offset = $lnk.data('offset') || 0;

    $WINDOW.scrollTo($elemToScroll, {duration: speed, offset: offset});
  });


  // Menus
  // -----

  (function() { // Чтобы потом с тачем не запариваться
    var $menus = $('.js-menu');

    if (IS_DESKTOP) {
      $menus.on('mouseenter.js-menu', 'li', function() {
        var self = $(this);
        clearTimeout(self.data('hoverTimeout'));
        self.addClass('is-hovered');
      });

      $menus.on('mouseleave.js-menu', 'li', function() {
        var self = $(this);
        self.data('hoverTimeout', setTimeout(function() {
          self.removeClass('is-hovered');
        }, 200));
      });
    }

    if (IS_MOBILE) {
      $menus.on('click.js-m-menu', 'a, span > span', function(e) {
        e.preventDefault();

        var $anchor = $(this);
        var $parent = $anchor.closest('li');
        var link = $anchor.attr('href');

        var isWithDropdown = $parent.hasClass('with-dropdown');
        var isOnHover = $parent.hasClass('is-hovered');

        $parent.siblings().removeClass('is-hovered');

        if (!isWithDropdown) {
          location.href = $anchor.attr('href');
        } else {
          if (isOnHover) {
            $parent.removeClass('is-hovered');
            if ( link ) location.href = link;
          } else {
            $parent.addClass('is-hovered');
          }
        }
      });
    }
  }());


  $('.js-menu-link').click(function(e) {
    e.preventDefault();

    var $menu = $( $(this).attr('href') );

    $.overlayLoader( true, { node: $menu, onShow: function() {
      $BODY.addClass('menu-is-visible');
    }, onHide: function() {
      $BODY.removeClass('menu-is-visible');
    }});

    $menu.find('.js-overlay').click(function() {
      $.overlayLoader( false, $menu );
    });
  });


  // Tabs
  // ----

  $('.js-tabs').each(function() {
    var $self = $(this);

    $self.find('.tabs-panel:first').show().trigger('tabsInit');
    $self.find('.tabs-nav li:first').addClass('active');
  });

  $('.js-tabs .tabs-nav li a').click(function(e) {
    e.preventDefault();

    var $self = $(this);
    var $panel = $( $self.attr('href') );

    $self.closest('li').addClass('active').siblings().removeClass('active');
    $panel.closest('.js-tabs').find('.tabs-panel').hide();
    $panel.fadeIn();

    // Вложенные табы
    $panel.find('.js-tabs').each(function() {
      var $self = $(this);
      $self.find('.tabs-panel:first').show().siblings().hide();
      $self.find('.tabs-nav li:first').addClass('active').siblings().removeClass('active');
    });

    $WINDOW.trigger('lookup'); // images search trigger for unveil plugin
  });

  $('.js-size-table-link').click(function(e) {
    $('#size-table .js-tabs .tabs-panel:first')
      .add( $('#size-table .js-tabs .js-tabs .tabs-panel:first') ).show().siblings().hide();
  });


  // Galleries
  // ---------

  // // init tosrus static gallery
  // $('.js-gallery').each(function() {
  //   $(this).find('.js-gallery-item').tosrus(TOSRUS_DEFAULTS);
  // });

  var pswpElement = document.querySelectorAll('.pswp')[0];
  var pswpUI = PhotoSwipeUI_Default;

  var pswpSettings = {};

  $('.js-gallery').each(createGallery);

  function createGallery() {
    var elem = this;
    var $items = $(elem).find('.js-gallery-item');
    var sources = [];

    $.each($items, function(k, v) {
      var $this = $(this);
      var img = new Image();
      var name = $this.data('item-name');
      var href = $this.data('item-href');

      $.data(this, 'image-id', k);

      img.src = $(this).attr('href');
      img.addEventListener('load', function() {
        sources[k] = {
          src: img.src,
          w: this.width,
          h: this.height
        };

        if (name && href) sources[k].title = '<a href="' + href + '">' + name + '</a>';
      });
    });

    $items.on('click', function(ev) {
      ev.preventDefault();
      pswpSettings.index = $.data(this, 'image-id');
      var pswp = new PhotoSwipe(pswpElement, pswpUI, sources, pswpSettings);
      pswp.init();
    });
  }


  // // init tosrus on single image
  // $('.js-zoom').each(function() {
  //   $(this).tosrus(TOSRUS_DEFAULTS);
  // });

  $('.js-zoom').on('click', function(e) {
    e.preventDefault();
    var img = new Image();
    var images = [];
    var D = $.Deferred();
    img.src = $(this).attr('href');

    img.onload = function() {
      images.push({
        src: img.src,
        w: this.width,
        h: this.height
      });

      return D.resolve();
    };

    $.when(D).then(function() {
      var pswp = new PhotoSwipe(pswpElement, pswpUI, images, {
        shareEl: false,
        arrowKeys: false
      });

      pswp.init();
    });
  });

  var visible = 3;
  if ( !IS_SMALL_MOBILE_WIDTH() ) {
    visible = 5;
  }
  $('.js-card-gallery-slider').tosrus({
    effect: 'slide',

    buttons: {
      next: '#card-gallery-next',
      prev: '#card-gallery-prev'
    },

    slides: {
      visible: visible,
      slide: 1
    }
  });


  // Rotators
  // --------

  $('.js-slideshow').each(function() {
    var $self = $(this);

    var tos = $self.tosrus({
      effect: 'slide',
      slides: {
        visible: 1
      },
      autoplay: {
        play: true,
        timeout: 7500
      },
      infinite: true,
      pagination: {
        add: true
      }
    });
  });

  $('.js-catalogue-actions-slider').each(function() {
    var $self = $(this);

    var tos = $self.tosrus({
      effect: 'slide',
      slides: {
        visible: 1
      },
      autoplay: {
        play: true,
        timeout: 7500
      },
      infinite: true,
      pagination: {
        add: true
      }
    });
  });

  var colorsCarouselInit = function(carousel) {
    var $self = carousel,
        $content = $self.find('.inner'),
        $carousel = $self.find('.product-card--other-colors-carousel');

    if ( $content.height() > $carousel.height() ) {
      $self.find('.carousel-next, .carousel-prev').addClass('visible');
    }

    $self.find('.carousel-next').click(function() {
      $carousel.scrollTop( $carousel.scrollTop() + 48 );
    });

    $self.find('.carousel-prev').click(function() {
      $carousel.scrollTop( $carousel.scrollTop() - 48 );
    });
  };

  $('.js-other-colors-carousel').each(function() {
    var $self = $(this);

    colorsCarouselInit( $self );
  });



  // Services carousel
  (function() { 'use strict'

    var defaults = {
      slides: {
        visible: calcVisibleSize()
      },

      wrapper: {
        classes: 'vitrine-swiper',
        onClick: null
      },

      buttons: {
        next: true,
        prev: true
      },

      keys: {
        prev: 37,
        next: 39,
        close: 27
      }
    }

    var carousel = new MonkeyTosrus('.js-services-carousel', defaults)

    $WINDOW.on('resize', function() {
      carousel.refresh({
        slides: {
          visible: calcVisibleSize()
        }
      })
    })

    function calcVisibleSize() {
      if (IS_DESKTOP_WIDTH()) return 5
      if (IS_NOTEBOOK_WIDTH()) return 4
      if (IS_SMALL_NOTEBOOK_WIDTH()) return 3
      if (IS_TABLET_WIDTH()) return 3
      if (IS_SMALL_MOBILE_WIDTH()) return 1
      if (IS_MOBILE_WIDTH()) return 2
    }
  }())


  // Scrolling to top
  // ----------------

  if ( !IS_MOBILE_WIDTH() ) {
    var goTopBtn = $('<div class="go-top-btn"></div>');
    goTopBtn.click(function() {
      $WINDOW.scrollTo(0, 200);
    });
    $WINDOW.scroll(function() {
      var scrollTop = $WINDOW.scrollTop();
      if ( scrollTop > 0 ) {
        goTopBtn.addClass('visible');
      } else {
        goTopBtn.removeClass('visible');
      }
    });
    $BODY.append( goTopBtn );
  }


  // Product details
  // ---------------

  var $vitrine = $('.vitrine:visible:first'),
      $vitrineFirstItem = $vitrine.find('.product:first'),
      calcDetailsWidth = $.noop(),
      vitrineProductWidth,
      vitrineGutter,
      detailsWidth;

  // if ( $vitrineFirstItem.next().length ) {
    calcDetailsWidth = function(vitrine) {
      // Расчет ширины блока с деталями товара на витрине
      if (vitrine) {
        $vitrine = vitrine;
      } else {
        $('.vitrine:visible:first');
      }

      $vitrineFirstItem = $vitrine.find('.product:first');

      vitrineProductWidth = $vitrineFirstItem.width();
      vitrineGutter = $vitrineFirstItem.next().offset().left - $vitrineFirstItem.offset().left - vitrineProductWidth;
      detailsWidth = vitrineProductWidth * 2 + vitrineGutter;
    }
  // }

  // else {
  //   calcDetailsWidth = $.noop();
  // }

  // $WINDOW.resize(calcDetailsWidth);

  if ( IS_TOUCH_DEVICE ) {
    $('.simple-icon a').click(function(e) {
      e.preventDefault();
    });

    $('.simple-icon').click(function() {
      $(this).toggleClass('is-hovered');
    });
  }

  $BODY.on('click', '.js-show-product-details', function(e) {
    // Показ деталей товара на разводных
    e.preventDefault();

    var $self = $(this),
        $product = $self.closest('.product'),
        $detailsBlock = $product.find('.js-product-details'),
        $dataBlock = $detailsBlock.find('.js-product-details-data');

    calcDetailsWidth( $self.closest('.vitrine') );

    if ( detailsWidth ) {
      $detailsBlock.width( detailsWidth );

      $WINDOW.resize(function() {
        calcDetailsWidth( $self.closest('.vitrine') );
        $detailsBlock.width( detailsWidth );
      });
    }

    if ( $dataBlock.html() === '' ) {
      $.mouseLoader(true);
      $.post($self.attr('href'), null, function (content) {
        $dataBlock.html( content );
        $product.addClass('active').siblings().removeClass('active');
        $.mouseLoader(false);
        colorsCarouselInit( $dataBlock.find('.js-other-colors-carousel') );
      });
    } else {
      $product.addClass('active').siblings().removeClass('active');
    }
  });

  $BODY.on('click', '.js-hide-product-details', function() {
    $(this).closest('.product').removeClass('active');
  });


  // Filters
  // -------

  var setCheckbox = function( checkbox ) {
    var $self = $(checkbox),
        $label = $self.closest('label').length ? $self.closest('label') : $('[for="' + $self.attr('id') + '"]');

    if ( $self.prop('checked') ) {
      $label.addClass('checked');
    } else {
      $label.removeClass('checked');
    }
  };

  var initFilters = function() {
    $('.checkbox-field, .checkbox, .color-box').find(':checkbox, :radio').on('change init', function() {
      setCheckbox( this );
    }).trigger('init');

    $('.js-toggle-filter').click(function() {
      $(this).closest('.filter-item').toggleClass('collapsed');
    });

    $('.js-more-filter-items').click(function(e) {
      e.preventDefault();

      var $filter = $(this).closest('.filter-item'),
          $fields = $filter.find('.checkbox-field').detach();

      $filter.toggleClass('show-all');

      if ( $filter.hasClass('show-all') ) {
        // При показе всех фильтров сортируем их по алфавиту
        $fields.sort(function(a, b) {
          return $(a).text().localeCompare($(b).text());
        });
      } else {
        // При показе популярных фильтров сортируем их по заданному порядку
        $fields.sort(function(a, b) {
          a = $(a).data('order') || 9999;
          b = $(b).data('order') || 9999;
          return a > b;
        });
      }

      $filter.find('.filter-body').prepend( $fields );
    });
  };

  $BODY.on('yiiListViewUpdated updateSelectionFilter', function() {
    initFilters();
    $BODY.removeClass('no-overflow');
  }).trigger('updateSelectionFilter');

  $BODY.on('click', '.filter-item label', function(e) {
    if ( $.isMouseLoaderActive() ) {
      e.preventDefault();
      e.stopPropagation();
    }
  });

  // Показ попапа с фильтрами на мобильных
  $BODY.on('click', '.js-mobile-filters-link', function(e) {
    e.preventDefault();

    var $target = $( $(this).attr('href') );

    $target.stop(true, true).fadeIn();

    $BODY.addClass('no-overflow');
  });

  $BODY.on('click', '.js-mobile-filters-close', function() {
    var $target = $(this).closest('.left-filters');

    $target.stop(true, true).fadeOut();

    $BODY.removeClass('no-overflow');
  });

  $BODY.on('click', '.js-collapse-filters', function(e) {
    e.preventDefault();

    var $self = $(this);

    if ( $self.hasClass('active') ) {
      $('.filter-item:not(.always-visible)').addClass('collapsed');
    } else {
      $('.filter-item:not(.always-visible)').removeClass('collapsed');
    }

    $self.toggleClass('active');
  });


  // Gift popup
  // ----------

  $('body').on('click', '.js-gift-link', function(e) {
    e.preventDefault();

    var $popup = $( $(this).attr('href') );

    $popup.stop(true, true).fadeIn();
  });

  $('body').on('click', '.js-gift-popup-close', function() {
    $(this).closest('.gift-popup').stop(true, true).fadeOut();
  });


  // Catalogue tag nav
  // -----------------
  (function() {
    var $nav = $('.js-tag-nav');

    if ( !$nav.length ) return;

    $nav.on('click', '.js-toggle', function() {
      $nav.toggleClass('is-expanded is-collapsed');
    });

    if ( $nav.find('a:last').position().top == $nav.find('a:first').position().top ) {
      $nav.find('.js-toggle').hide();
    }
  }());


  // Mobile vitrine swiper
  // ---------------------

  if ( IS_TABLET_WIDTH() || IS_MOBILE_WIDTH() ) {
    $('.js-vitrine-swiper').each(function() {
      var $vitrine = $(this),
          size = 3;

      if ( IS_MOBILE_WIDTH() ) {
        size = 2;
      }

      if ( IS_SMALL_MOBILE_WIDTH() ) {
        size = 1;
      }

      $vitrine.find('.product-dummy').remove();

      $vitrine.tosrus({
        slides: {
          visible: size
        },

        wrapper: {
          classes: 'vitrine-swiper',
          onClick: null
        },

        buttons: {
          next: true,
          prev: true
        },

        keys: {
          prev: 37,
          next: 39,
          close: 27
        }
      });
    });
  }


  // Mobile category selector
  // ------------------------

  $('.js-category-selector').change(function() {
    var url = $(this).val();
    document.location = url;
  });


  // Mobile blocks toggler
  // ---------------------

  $('.js-mobile-toggler').each(function() {
    var $toggler = $(this),
        $togglerTrigger = $toggler.find('.mobile-toggler--caption');

    $togglerTrigger.click(function() {
      $toggler.toggleClass('collapsed');
    });
  });


  // Brands carousel
  // ---------------

  (function() {
    var $container = $('#js-brands-carousel-tmpl');
    var tmpl = $container.html();
    var selector = '.js-brands-carousel';

    if (!$container.length) return;

    // initialize tosrus

    function init() {
      if (isLargeScreen()) {
        if (isInitialized()) return;

        return $(selector).tosrus({
          slides: {
            visible: 6
          },

          buttons: {
            prev: '.brands-carousel .carousel-prev',
            next: '.brands-carousel .carousel-next'
          }
        });
      }

      else if (isInitialized()) {
        return $container.html(tmpl);
      }
    } init();

    // add event listeners

    $WINDOW.on('resize', init);


    // helper functions

    function isInitialized() {
      return Boolean($.data($(selector).get(0), 'tosrus'));
    }

    function isLargeScreen() {
      return $(window).width() > MOBILE_WIDTH;
    }
  }());


  // Brand info popups
  // -----------------

  $('.js-brand-info-link').click(function() {
    var $this = $(this),
        $brand = $this.closest('.js-brand');
    $brand.toggleClass('active').find('.js-popup').toggle();
    $brand.siblings().removeClass('active').find('.js-popup').hide();
  });

  $('.js-brand-popup-close').click(function() {
    var $this = $(this),
        $brand = $this.closest('.js-brand');
    $brand.removeClass('active').find('.js-popup').hide();
  });

  $('.js-page-selector').change(function() {
    window.location = $(this).val();
  });


  // Product card size choice
  // ------------------------

  $('body').on('changeCardSize', function(event, sender, shopElement, type) {

/*    console.log(event);
    console.log(sender);
    console.log(shopElement);
    console.log(type);*/

    var $panel = shopElement.closest('.tabs-panel');

    if( sender.hasClass('allowedBuy') )
    {
      $('.js-not-available-block').hide();
      $('.js-wait-incoming-block').hide();
      $('.js-card-buttons-block').show();
      $('.js-card-basket-button:not(.add-through-popup-basket)').show();
      $('.js-card-basket-button.add-through-popup-basket').hide();
    }
    else if( !sender.hasClass('allowedBuy') )
    {
      $('.js-not-available-block').show();
      $('.js-wait-incoming-block').show();
      $('.js-card-buttons-block').hide();
      $('.js-card-basket-button:not(.add-through-popup-basket)').hide();
      $('.js-card-basket-button.add-through-popup-basket').show();
    }

    if ( shopElement.hasClass('disabled') ) {
      $panel.find('.avail-buttons').stop(true, true).hide();
      $panel.find('.not-avail-buttons').stop(true, true).fadeIn();
    } else {
      $panel.find('.avail-buttons').stop(true, true).fadeIn();
      $panel.find('.not-avail-buttons').stop(true, true).hide();
    }

    $('.js-card-buttons-block .to-basket').data(sender.data());

    // Собщить о поступлении
    if( $('#WaitIncoming_offer_id').length > 0 )
      $('#WaitIncoming_offer_id').val(sender.data('id'));
  });


  $('.js-size-toggler:not(.table-view) .size').click(function() {
    $(this).addClass('active').siblings().removeClass('active');
    var shopElement = $('.js-size-toggler.table-view .size[data-id=' + $(this).data('id') + ']');
    shopElement.addClass('active').closest('tr').addClass('active').siblings().removeClass('active').find('.size').removeClass('active');

    $('body').trigger('changeCardSize', [$(this), shopElement, 'delivery']);
  });

  $('.js-size-toggler.table-view .size').click(function() {
    $(this).addClass('active').closest('tr').addClass('active').siblings().removeClass('active').find('.size').removeClass('active');
    var deliveryElement = $('.js-size-toggler:not(.table-view) .size[data-id=' + $(this).data('id') + ']');
    deliveryElement.addClass('active').siblings().removeClass('active');

    $('body').trigger('changeCardSize', [$(this), $(this), 'shop']);
  });

  $('.js-size-toggler.table-view tr').click(function(e) {
    if ( $( e.target ).hasClass('size') ) return;
    $(this).find('.size').click();
  });

  $('.js-basket-button-mirror').click(function(e){
    e.preventDefault();
    if( $('.js-size-toggler .size.active').length )
      $('.js-card-buttons-block .to-basket').trigger('click');
    else
      $('.js-card-buttons-block .add-through-popup-basket').trigger('click');
  });

  // More card params toggler
  // ------------------------

  $('.js-card-params-toggler').click(function(e) {
    e.preventDefault();

    var $self = $(this),
        $target = $( $self.attr('href') );

    $target.addClass('expanded');
    $self.hide();
  });


  // Card features
  // -------------

  $('.js-feature-point').click(function() {
    $(this).addClass('active');
  });

  $('.js-feature-point-close').click(function(e) {
    e.stopPropagation();
    $(this).closest('.js-feature-point').removeClass('active');
  });

  $('.js-toggle-product-features').click(function(e) {
    e.preventDefault();

    $(this).toggleClass('active');
    $('.js-card-features').stop(true, true).fadeToggle();
  });


  // Card zoom
  // ---------

  if ( !IS_MOBILE_WIDTH() && !IS_TABLET_WIDTH() ) {
    $('.js-card-zoom').click(function(e) {
      e.preventDefault();

      var $self = $(this);

      if ( !$self.hasClass('active') ) {

        var $pic = $('.product-card--main-image img');

        $pic.imagezoomsl({
          loadinggif: '/i/ajax/ajax.gif',
          loadopacity: 0.5,
          loadbackground: '#fff',
          zoomrange: [2, 2],
          zoomstart: 2,
          innerzoom: true,
          magnifierborder: 'none',
          magnifiersize: [1000, 600]
        });

      } else {

        $('.magnifier, .statusdiv, .tracker').remove();

      }

      $self.toggleClass('active');
    });
  }


  // Toggle compare params
  // ---------------------

  $('.js-toggle-compare-params').click(function(e) {
    e.preventDefault();

    $(this).hide().closest('.compare').removeClass('collapsed');
  });


  // Compare tables
  // --------------

  window.initCompare = function() {
    $('.js-compare').each(function() {
      // Выравниваем высоту ячеек в таблицах сравнения
      var $self = $(this),
          $compareHeaderRows = $self.find('.params-half tr'),
          $compareBodyRows = $self.find('.values-half tr'),
          $panel = $self.closest('.tabs-panel'),
          $compareBody = $('.compare-body'),
          isHidden = false;
      if ( $panel.is(':hidden') ) {
        $panel.show();
        isHidden = true;
      }
      // $compareHeaderRows.each(function(index) {
      //   var $cells = $(this).add( $compareBodyRows.filter(':eq(' + index + ')') ).find('td'),
      //       maxHeight = Math.max.apply(null, $cells.map(function() { return $(this).outerHeight() }));
      //   $cells.innerHeight( maxHeight );
      // });
      if ( isHidden ) {
        $panel.hide();
      }

      // Горизонтальный скролл
      // $self.find('.values-half').perfectScrollbar({
      //   useBothWheelAxes: true,
      //   suppressScrollY: true
      // });

      // Карусель
      var carouselSize = 4;

      if ( IS_SMALL_NOTEBOOK_WIDTH() ) {
        carouselSize = 3;
      } else if ( IS_TABLET_WIDTH() || IS_MOBILE_WIDTH() ) {
        carouselSize = 2;
      }

      var compareCarousel = $self.find('.values-half .vitrine').tosrus({
        effect: 'slide',

        wrapper: {
          onClick: null
        },

        slides: {
          visible: carouselSize,
          slide: 1
        }
      });

      compareCarousel.bind('sliding.tos', function(e, index) {
        $compareBody.find('tr').each(function() {
          var $row = $(this).find('td:not(.compare-table-icon):not(.compare-table-caption)');
          $row.hide().slice(index, index + carouselSize).show();
        });
      });

      // Показ всех параметров
      $('.js-compare-params-all').click(function() {
        $('.toggle-compare-params').removeClass('active');
        $(this).addClass('active');

        $('.compare-body tr').stop(true, true).fadeIn();
      });

      // Показ только различающихся параметров
      $('.js-compare-params-different').click(function() {
        $('.toggle-compare-params').removeClass('active');
        $(this).addClass('active');

        $('.compare-body tr').each(function(index) {
          // if ( index == 0 ) return; // Для шапки таблицы сравнение пропускаем
          var $self = $(this),
              $cells = $self.find('td:not(.compare-table-icon):not(.compare-table-caption):not(.dummy)'),
              different = false;
          for ( var i = 1; i < $cells.length; i++ ) {
            if ( $( $cells[0] ).text() != $( $cells[i] ).text() ) {
              different = true;
              break;
            }
          }
          if ( !different ) {
            $self.stop(true, true).fadeOut();
          }
        });
      });

      if ( $WINDOW.width() > TABLET_WIDTH ) {
        var $compareHeader = $('.compare-header'),
            compareHeaderOffset = $compareHeader.offset().top;

        $WINDOW.scroll(function() {
          var scrollTop = $WINDOW.scrollTop();

          if ( scrollTop > compareHeaderOffset ) {
            $compareHeader.addClass('fixed');
          } else {
            $compareHeader.removeClass('fixed');
          }
        });
      }
    });
  };

  initCompare();


  // Basket float block
  // ------------------

  window.initBasketRight = function() {
    var $basketRight = $('.js-basket-right');
    // Плавающий блок Итого / оформить заказ в корзине
    if ($basketRight.length) {
      if (!IS_MOBILE_WIDTH()) {
        var basketRightBlockHeight = $basketRight.find('.basket-right-panel').outerHeight(),
          basketRightBlockTop = $basketRight.offset().top,
          footerTop = $('.footer').offset().top;

        $WINDOW.on('scroll.basket-float', function () {
          var scrollTop = $WINDOW.scrollTop();

          if (basketRightBlockTop <= scrollTop + 10) {
            $basketRight.addClass('fixed');

            if (basketRightBlockHeight + scrollTop + 30 >= footerTop) {
              $basketRight.addClass('bottom');
            } else {
              $basketRight.removeClass('bottom');
            }
          } else {
            $basketRight.removeClass('fixed');
          }
        });
      }
    }
  };

  var setRadio = function( radio ) {
    var $self = $(radio),
        $label = $self.closest('label').length ? $self.closest('label') : $('[for="' + $self.attr('id') + '"]'),
        $group = $('[name="' + $self.attr('name') + '"]'),
        // $groupLabels = $group.closest('label').length ? $group.closest('label') : $('[for="' + $self.attr('id') + '"]'),
        $checkedInput = $group.filter(':checked');

    $group.each(function() {
      var $self = $(this),
          $label = $self.closest('label').length ? $self.closest('label') : $('[for="' + $self.attr('id') + '"]');

      $label.removeClass('checked');
    });

    if ($checkedInput.closest('label').length) {
      $checkedInput.closest('label').addClass('checked');
    } else {
       $('[for="' + $checkedInput.attr('id') + '"]').addClass('checked');
    }

    // if ( $self.prop('checked') ) {
    //   $label.addClass('checked');
    // } else {
    //   $label.removeClass('checked');
    // }
  };

  $('.radio-field :radio').on('change init', function() {
    setRadio( this );
  }).trigger('init');

  // $('.js-popup-trigger-input').click(function(e) {
  //   e.preventDefault();

  //   var $self = $(this),
  //       $target = $( $self.attr('href') );

  //   $target.trigger('click');

  //   $.overlayLoader(false, $self.closest('.js-popup'));
  // });


  // News layout
  // -----------

  var $newsList = $('.js-news-layout');

  if ( !IS_SMALL_MOBILE_WIDTH() ) {
    if ( $newsList.length ) {
      $newsList.isotope({
        itemSelector: '.news-announce',
        sortBy : 'original-order',
        percentPosition: true,
        masonry: {
          gutter: '.gutter-sizer'
        }
      });

      $newsList.imagesLoaded().progress(function() {
        $newsList.isotope('layout');
      });
    }
  }


  // Action timer
  // ------------

  var $actionTimer = $('.js-action-timer');

  if ( $actionTimer.length ) {
    var $days = $actionTimer.find('.days'),
        $hours = $actionTimer.find('.hours'),
        $minutes = $actionTimer.find('.minutes'),
        $seconds = $actionTimer.find('.seconds'),
        days = $days.text(),
        hours = $hours.text(),
        minutes = $minutes.text(),
        seconds = $seconds.text();

    var actionTimer = setInterval(function() {
      if ( seconds > 0 ) {
        seconds -= 1;
      } else {
        seconds = 59;
        if ( minutes > 0 ) {
          minutes -= 1;
        } else {
          minutes = 59;
          if ( hours > 0 ) {
            hours -= 1;
          } else {
            hours = 23;
            if ( days > 0 ) {
              days -= 1;
            } else {
              stopActionTimer();
            }
            $days.text( days );
          }
          $hours.text( hours );
        }

        if (minutes < 10) {
          $minutes.text( '0' + minutes );
        } else {
          $minutes.text( minutes );
        }
      }

      if (seconds < 10) {
        $seconds.text( '0' + seconds );
      } else {
        $seconds.text( seconds );
      }
    }, 1000);
  }

  function stopActionTimer() {
    clearInterval( actionTimer );
    $days.text( 0 );
    $hours.text( 0 );
    $minutes.text( '00' );
    $seconds.text( '00' );
  }


  // Orders history toggle
  // ---------------------

  $('.js-toggle-order').click(function() {
    $(this).closest('.js-order').toggleClass('active');
  });


  // Scrolling to top
  // ----------------
  var $goTopBtn = $('<div class="go-top-btn"></div>');

  // if ( !IS_MOBILE_WIDTH() ) {
    $goTopBtn.click(function() {
      $(window).scrollTo(0, 200);
    });

    $(window).scroll(function() {
      var scrollTop = $(window).scrollTop();
      if ( scrollTop > 0 ) {
        $goTopBtn.addClass('visible');
      } else {
        $goTopBtn.removeClass('visible');
      }
    });

    $BODY.append( $goTopBtn );
  // }


  // Kladr
  // -----
  /* TODO: НЕ РАБОТАЕТ
  (function() {
    var $address = $('#OrderDelivery_address')

    function init() {
      var isMoscow = $('#delivery input:radio:checked').attr('id') == 'OrderDelivery_delivery_type_id_0'

      $address.kladr({
        parentType: isMoscow ? $.kladr.type.region : null,
        parentId: isMoscow ? '7700000000000' : null
      })
    } init()


    $DOCUMENT.on('change.kladr', '#delivery input:radio', init)
  }())

  $('#OrderDelivery_address').kladr({ oneString: true })
  */


  // Custom scrollbar
  // ----------------

  $('.js-scrollbar').perfectScrollbar();


  // User Events
  //------------------
  //Попап обратный звонок
  $('body').on('click', 'a[href="#callback-popup"]', function(e){
    window.CALLBACKS.eventCallbackShow();
  });

  $('body').on('click', '#callback-popup .js-popup-close', function(e){
    window.CALLBACKS.eventCallbackClose();
  });

  $('body').on('click', '#callback-popup .form-submit .btn', function (e) {
    window.CALLBACKS.eventCallbackSend();
  });

  //Попап заказа в 1 клик
  $('body').on('click', '.one-click-btn', function(e){
    window.CALLBACKS.eventBuyOneClickShow();
  });

  $('body').on('click', '#fast-order-popup-basket .js-popup-close', function(e) {
    window.CALLBACKS.eventBuyOneClickClose();
  });

  $('body').on('click', '#fast-order-popup-basket .form-submit .btn', function(e) {
    window.CALLBACKS.eventBuyOneClickSend();
  });

  //Бронирование
  $('body').on('click', '.js-basket-button-mirror', function(e) {
    window.CALLBACKS.eventBooking();
  });

  //Добавление товара в корзину
  $('body').on('click', '.buy-btn', function(e) {
    window.CALLBACKS.eventBasketAddProduct();
  });

  $('body').on('click', '.js-order-submit-button', function(e) {
    window.CALLBACKS.eventOrderSubmit();
  });

  //Попап купить дешевле
  $('body').on('click', '#cheaper-popup .form-submit .btn', function(e){
    window.CALLBACKS.eventCheaperSend();
  });

  $('body').on('click', '#cheaper-popup .cheaper-popup--close', function(e){
    window.CALLBACKS.eventCheaperClose();
  });

  //Попап купить дешевле на странице со спец ценой
  $('body').on('click', '#cheaper-popup--spec .form-submit .btn', function(e){
    yaCounter27879012.reachGoal('PopUpCpecSend');
  });

  $('body').on('click', '#cheaper-popup--spec .cheaper-popup--close', function(e){
    yaCounter27879012.reachGoal('PopUpCpecClose');
  });
})();
