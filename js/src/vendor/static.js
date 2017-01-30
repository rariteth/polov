var waitForAjax = false,
    dfd;

var CALLBACKS = {
  eventFastOrderSuccess: function(data) {
    /**
     * Уведомляем TagManager об успешном быстром заказе
     * и передаем параметры заказа. Остальную работу по уведомлению сторонних
     * систем аналитики и партнеров производить в TagManager'e
     * @see https://developers.google.com/tag-manager/devguide#events
     */
    try {
      dataLayer.push({'order': data.order});
      dataLayer.push({'event': 'eventFastOrderSuccess'});
    } catch (error) {
      console.log(error);
    }
  },

  /** Заказ обратного звонка. Вызов. */
  eventCallbackShow: function(data) {
    try {
      dataLayer.push({event: 'eventCallbackShow'});
      yaCounter27879012.reachGoal('CallOpen');
      ga('send', 'event', 'Заказ звонка', 'Вызов');
    } catch (error) {
      console.log(error);
    }
  },

  /** Popup заказа обратного звонка. Отправка данных. */
  eventCallbackSend: function(data) {
    try {
      dataLayer.push({event: 'eventCallbackSend'});
      yaCounter27879012.reachGoal('CallSend');
      ga('send', 'event', 'Заказ звонка', 'Отправил');
    } catch (error) {
      console.log(error);
    }
  },

  /** Popup заказа обратного звонка. Закрытие попапа. */
  eventCallbackClose: function(data) {
    try {
      dataLayer.push({event: 'eventCallbackClose'});
      yaCounter27879012.reachGoal('CallClose');
      ga('send', 'event', 'Заказ звонка', 'Закрыл');
    } catch (error) {
      console.log(error);
    }
  },

  /** Товар добавлен в корзину */
  eventBasketAddProduct: function(data) {
    try {
      dataLayer.push({event: 'eventBasketAddProduct'});
      yaCounter27879012.reachGoal('OrderClick');
      ga('send', 'event', 'Товары', 'Добавил');
    } catch (error) {
      console.log(error);
    }
  },

  /** Купить в 1 клик. Вызов */
  eventBuyOneClickShow: function(data) {
    try {
      dataLayer.push({event: 'eventBuyOneClickShow'});
      yaCounter27879012.reachGoal('OneClickOpen');
      ga('send', 'event', 'Купить в 1 клик', 'Вызов');
    } catch (e) {
      console.log(e);
    }
  },

  /** Купить в 1 клик. Отправка */
  eventBuyOneClickSend: function(data) {
    try {
      dataLayer.push({event: 'eventBuyOneClickSend'});
      yaCounter27879012.reachGoal('OneClickSend');
      ga('send', 'event', 'Купить в 1 клик', 'Отправил');
    } catch (error) {
      console.log(error);
    }
  },

  /** Купить в 1 клик. Закрытие */
  eventBuyOneClickClose: function(data) {
    try {
      dataLayer.push({event: 'eventBuyOneClickClose'});
      yaCounter27879012.reachGoal('OneClickClose');
      ga('send', 'event', 'Купить в 1 клик', 'Закрыл');
    } catch (error) {
      console.log(error);
    }
  },

  /** Бронирование товара */
  eventBooking: function(data) {
    try {
      dataLayer.push({event: 'eventBooking'});
      yaCounter27879012.reachGoal('Bron');
      ga('send', 'event', 'Карточка товара', 'Забронировал');
    } catch (error) {
      console.log(error);
    }
  },

  /** Оформить заказ **/
  eventOrderSubmit: function(data) {
    try {
      dataLayer.push({event: 'eventOrderSubmit'});
      yaCounter27879012.reachGoal('OrderSend');
      ga('send', 'event', 'Корзина', 'Заказал');
    } catch (error) {
      console.log(error);
    }
  },

  /** Заказ оформлен. Страница "Ваш заказ оформлен. Спасибо за покупку" **/
  eventOrderSuccess: function(data) {
    waitForAjax = true;
    dfd = $.Deferred();

    try {
      var order = data.order;

      //Yandex ecommerce
      dataLayer.push({
        "ecommerce": {
          "currencyCode": "RUB",
          "purchase": {
            "actionField": {
              "id" : order.id,
            },
            "products": order.items.reduce(function(items, item, i, arr) {
              items.push({
                id: item.id,
                name: item.name,
                price: item.price,
                quantity: item.quantity,
              });
              return items;
            }, []),
          }
        }
      });

      //Google ecommerce
      ga('require', 'ecommerce');
      ga('ecommerce:addTransaction', {
        'id': order.id,
        'revenue': order.totalSum
      });

      for(var i = 0; i < order.items.length; i++) {
        ga('ecommerce:addItem', {
          'id': order.id,
          'name': order.items[i].name,
          'price': order.items[i].price,
          'quantity': order.items[i].quantity
        });
      }
      ga('ecommerce:send');
    } catch (error) {
      console.log(error);
    }

    dfd.resolve();
  },

  /** Купить дешевле закрыть **/
  eventCheaperClose: function(data) {
    try {
      dataLayer.push({event: 'eventCheaperClose'});
      yaCounter27879012.reachGoal('PopUpClose');
    } catch (error) {
      console.log(error);
    }
  },

  /** Купить дешевле отправить **/
  eventCheaperSend: function(data) {
    try {
      dataLayer.push({event: 'eventCheaperSend'});
      yaCounter27879012.reachGoal('PopUpSend');
    } catch (error) {
      console.log(error);
    }
  },
};

function checkResponse(response, form)
{
  if( response === undefined || response === null )
    return;

  if( response.status == 'ok' )
  {
    waitForAjax = false;

    if( response.updateElements !== undefined )
      updateElements(response.updateElements);

    if( response.hideElements !== undefined )
      hideElements(response.hideElements);

    if( response.showElements !== undefined )
      showElements(response.showElements);

    if( response.removeElements !== undefined )
      removeElements(response.removeElements);

    if( response.overlayLoader !== undefined )
      $.overlayLoader(true, response.overlayLoader);

    if( response.callbacks !== undefined )
      callCallbacks(response.callbacks)

    var resolveAfterCallbacks = function() {
      if( response.reload !== undefined )
        location.reload();

      if( response.redirect !== undefined )
        location.href = response.redirect;

      if( response.message !== undefined )
        alert(response.message);
    }

    if ( waitForAjax ) {
      dfd.done(function() {
        resolveAfterCallbacks();
      });
    } else {
      resolveAfterCallbacks();
    }
  }

  if( response.status == 'ok' &&  form !== undefined )
  {
    if( response.validateErrors !== undefined )
    {
      show_yii_errors_messages(form, $.parseJSON(response.validateErrors));
      form.data("settings").submitting = false;
      if( response.scrollTo !== undefined )
        scroll_to(response.scrollTo.to, response.scrollTo.time, response.scrollTo.topMargin);
    }

    if( response.messageForm !== undefined )
    {
      form.html('<div id=\'form-success-message\'>' + response.messageForm + '</div>');

      if( response.scrollOnMessage === true )
        scroll_to('#form-success-message');
    }
  }

  $.mouseLoader(false);
}


function updateElements(data)
{
  for(var i in data)
  {
    if( data.hasOwnProperty(i) )
    {
      selector = '.' + i + ',#' + i;

      if( $(selector).is('input') )
        $(selector).val(data[i]);
      else if( $(selector).hasClass('text') )
        $(selector).text(data[i]);
      else
      $(selector).replaceWith(data[i]);
    }
  }
}

function hideElements(data)
{
  for(var i in data)
  {
    if( data.hasOwnProperty(i) )
    {
      selector = '.' + data[i] + ',#' + data[i];
      if( $(selector).length )
        $(selector).hide();
    }
  }
}

function showElements(data)
{
  for(var i in data)
  {
    selector = '.' + data[i] + ',#' + data[i];

    if( data.hasOwnProperty(i) )
      if( $(selector).length )
        $(selector).show();
  }
}

function removeElements(data)
{
  for(var i in data)
  {
    if( data.hasOwnProperty(i) )
      if( $('.' + data[i]).length )
        $('.' + data[i]).remove();
  }
}

function callCallbacks(data)
{
  for(i in data)
  {
    if( CALLBACKS && CALLBACKS[i] !== undefined )
    {
      CALLBACKS[i](data[i]);
    }
  }
}

function show_yii_errors_messages(form, messages)
{
  var data = form.data();

  form.yiiactiveform.updateSummary(form, messages);

  $.each(data.settings.attributes, function ()
  {
    if( $('#' + this.errorID).length )
    {
      form.yiiactiveform.updateInput(this, messages, form)
      delete messages[this.id];
    }
  });

  var error = [];
  for(var i in messages)
    if(messages.hasOwnProperty(i))
      error.push(messages[i].join("\n"));

  if(error.length)
    alert(error.join("\n"));
}