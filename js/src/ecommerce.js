'use strict';

class ECommerce {

  push(data) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(data);
  }

  //просмотр товаров в витринах
  impressions(impressions) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'impressions': impressions
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Product Impressions',
      'gtm-ee-event-non-interaction': 'True'
    });
  }

  //клик по товару
  click(click) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'click': click
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Product Clicks',
      'gtm-ee-event-non-interaction': 'False',
    });
  }

  //детальный просмотр товара
  detail(detail) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'detail': detail
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Product Details',
      'gtm-ee-event-non-interaction': 'True',
    });
  }

  add(add) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'add': add,
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Adding a Product to a Shopping Cart',
      'gtm-ee-event-non-interaction': 'False',
    });
  }

  remove(remove) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'remove': remove
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Removing a Product from a Shopping Cart',
      'gtm-ee-event-non-interaction': 'False',
    });
  }

  checkout(checkout) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'checkout': checkout,
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Checkout Step 1',
      'gtm-ee-event-non-interaction': 'False',
    })
  }

  purchase(purchase) {
    this.push({
      'ecommerce': {
        'currencyCode': 'RUB',
        'purchase': purchase,
      },
      'event': 'gtm-ee-event',
      'gtm-ee-event-category': 'Enhanced Ecommerce',
      'gtm-ee-event-action': 'Purchase',
      'gtm-ee-event-non-interaction': 'False',
    });
  }
}

window.ecommerce = new ECommerce();

//---------------------------------------------------------
//Регистрация обработчиков событий для расширенной торговли
//---------------------------------------------------------
$(document).on('detail.ecommerce', '.js-ecommerce-detail', function(event, data) {
  var _ = $.extend({}, $(event.target).data('ecommerce'), data);
  window.ecommerce.detail(_);
});

$(document).on('click.ecommerce', '.js-ecommerce-click', function(event, data) {
  var _ = $.extend({}, $(event.target).data('ecommerce'), data);
  window.ecommerce.click(_);
});






//Добавление товара в корзину
$(document).on('click', '.js-ee-add', function(e) {
  let add = $(this).data('eeAdd');
  window.ecommerce.add(add);
});

//Удаление товара из корзины
$(document).on('click', '.js-ee-remove', function(e) {
  let remove = $(this).data('eeRemove');
  window.ecommerce.remove(remove);
});

//1 и 2 шаги заказа
$(document).ready(function(){
  if($('.js-ee-checkout').length === 0) {
    return false;
  }
  let checkout = $('.js-ee-checkout').data('eeCheckout');
  window.ecommerce.checkout(checkout);
});

//Заказ оформлен. 3 шаг.
$(document).ready(function(){
  if($('.js-ee-purchase').length === 0) {
    return false;
  }
  let purchase = $('.js-ee-purchase').data('eePurchase');
  window.ecommerce.purchase(purchase);
});

//Просмотр витрин товаров (разводные, хиты, аналоги, ...)
(function(){

  //Просмотр карточки товара
  $('.js-ecommerce-detail').trigger('detail.ecommerce');



  let waiting = false,
    endScrollHandle,
    viewed = [],
    clicked = [];

  function isInScreen(current) {
    var scrollTop  = $(window).scrollTop();
    var windowHeight = $(window).height();
    if (scrollTop <= current.offset().top && (current.height() + current.offset().top) < (scrollTop + windowHeight)) {
      return true;
    }
    return false;
  }

  function getVisibleProducts() {
    let impressions = [];
    $('.js-ecommerce-impression').filter(function(index) {
      let product = $(this).data('ecommerce');
      return isInScreen($(this)) && viewed.indexOf(product) == -1;
    }).each(function (index) {
      let product = $(this).data('ecommerce');
      impressions.push(product);
      viewed.push(product);
    });
    return impressions;
  }

  function impressionsHandler() {
    let products = getVisibleProducts();
    if(products.length > 0) {
      window.ecommerce.impressions(products);
    }
  }

  $(window).scroll(function() {

    if (waiting) {
      return;
    }
    waiting = true;

    // clear previous scheduled endScrollHandle
    clearTimeout(endScrollHandle);

    impressionsHandler();

    setTimeout(function () {
      waiting = false;
    }, 500);

    endScrollHandle = setTimeout(function () {
      impressionsHandler();
    }, 700);
  });
})();
