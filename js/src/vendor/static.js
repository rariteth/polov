var CALLBACKS = {
  eventFastOrderSuccess: function(data) {
    /**
     * Уведомляем TagManager об успешном быстром заказе
     * и передаем параметры заказа. Остальную работу по уведомлению сторонних
     * систем аналитики и партнеров производить в TagManager'e
     * @see https://developers.google.com/tag-manager/devguide#events
     */
    dataLayer.push({'event': 'eventFastOrderSuccess'});
    dataLayer.push({'order': data});
  },

  /** Заказ обратного звонка. Вызов. */
  eventCallbackShow: function(data) {
    dataLayer.push({event: 'eventCallbackShow'});
    ga('send', 'event', 'Заказ звонка', 'Вызов');
    yaCounter27879012.reachGoal('CallOpen');
  },

  /** Popup заказа обратного звонка. Отправка данных. */
  eventCallbackSend: function(data) {
    dataLayer.push({event: 'eventCallbackSend'});
    ga('send', 'event', 'Заказ звонка', 'Отправил');
    yaCounter27879012.reachGoal('CallSend');
  },

  /** Popup заказа обратного звонка. Закрытие попапа. */
  eventCallbackClose: function(data) {
    dataLayer.push({event: 'eventCallbackClose'});
    ga('send', 'event', 'Заказ звонка', 'Закрыл');
    yaCounter27879012.reachGoal('CallClose');
  },

  /** Товар добавлен в корзину */
  eventBasketAddProduct: function(data) {
    dataLayer.push({event: 'eventBasketAddProduct'});
  },

  /** Купить в 1 клик. Вызов */
  eventBuyOneClickShow: function(data) {
    dataLayer.push({event: 'eventBuyOneClickShow'});
    ga('send', 'event', 'Купить в 1 клик', 'Вызов');
    yaCounter27879012.reachGoal('OneClickOpen');
  },

  /** Купить в 1 клик. Отправка */
  eventBuyOneClickSend: function(data) {
    dataLayer.push({event: 'eventBuyOneClickSend'});
    ga('send', 'event', 'Купить в 1 клик', 'Закрыл');
    yaCounter27879012.reachGoal('OneClickClose');
  },

  /** Купить в 1 клик. Закрытие */
  eventBuyOneClickClose: function(data) {
    dataLayer.push({event: 'eventBuyOneClickClose'});
    ga('send', 'event', 'Купить в 1 клик', 'Отправил');
    yaCounter27879012.reachGoal('OneClickSend');
  },

  /** Бронирование товара */
  eventBooking: function(data) {
    dataLayer.push({event: 'eventBooking'});
  },

  eventOrderSubmit: function(data) {
    dataLayer.push({event: 'eventOrderSubmit'});
  }

};

function checkResponse(response, form)
{
  if( response === undefined || response === null )
    return;

  if( response.status == 'ok' )
  {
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


    if( response.reload !== undefined )
      location.reload();

    if( response.redirect !== undefined )
      location.href = response.redirect;

    if( response.message !== undefined )
      alert(response.message);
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
      CALLBACKS[i](data[i]);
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