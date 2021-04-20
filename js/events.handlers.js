// data-event="click" data-event-name="clicktel"

argilla.event.attachEventHandler('load.page', function(data) {
/*
  switch (data.route) {
    case "order/thirdStep": //  3-й шаг корзины
      yaReachGoal('smart_checkout');
      break;
  }*/

});

function yaReachGoal(name) {
  if(argilla.debug)
    console.log('ya goal ' + name);
  else
    ym(24637505, 'reachGoal', name);
}
function gaReachGoal(action, type, desc, name) {
  if(argilla.debug)
    console.log('ga ' + action + type + desc + name);
  else
    ga(action, type, desc, name)
}

argilla.event.attachEventHandler('click', function(eventName) {
  if( typeof eventName === 'number')
    return;

  switch (eventName) {

    case "detailsClick":
      yaReachGoal("cart_quantity");
      break;

    default:
      yaReachGoal(eventName);
/*      if (eventName.match(/clickService\d+/)) {
        yaReachGoal(eventName);
      }*/
  }
});

argilla.event.attachEventHandler('response.success', function(data) {

  if (data.form == "Question" ) // успешная отправка формы с info страниц
  {
    yaReachGoal('sendform');
    gaReachGoal('send', 'event', 'Отправка формы', 'sendform');
  }
  if (data.form == "FastOrder" ) // успешная отправка формы с info страниц
  {
    yaReachGoal('kup1click_ok');
    gaReachGoal('send', 'event', 'Отправка формы', 'kup1clickok');
  }

  if( data.form == "argilla\\modules\\subscribe\\models\\Subscribe" ) // подписка на рассылку
  {
    yaReachGoal('rassilka');
  }

  if( data.form == "ContactForm" ) // Отзыв в контактах
  {
    yaReachGoal('otzivkont');
  }

  if( data.form == "Callback" ) // Обратный звонок
  {
    yaReachGoal('callsend');
    gaReachGoal('send', 'event', 'Отправка формы', 'callsend');
  }

  //console.log(data);
});

argilla.event.attachEventHandler('show.popup', function(data) {

  if (data.selector == "popup-fastOrderbasket") // открыта форма 1 клик
  {
    yaReachGoal('kup1click_click');
  }
  //console.log(data);
});

argilla.event.attachEventHandler('quizFromSubmit', function(data) {
  if (data.result == "quizSentSuccess") //  Отправил онлайн-помощник
  {
    yaReachGoal('kvizsend');
  }
});

argilla.event.attachEventHandler('purchase', function(order) {
  var dfd = argilla.createCallbackDeferred();

  try {
    //Yandex ecommerce
    dataLayer.push({
      "ecommerce": {
        "currencyCode": "RUB",
        "purchase": {
          "actionField": {
            "id" : order.id,
          },
          "products": order.products,
        }
      }
    });

    yaReachGoal('purchase');
  } catch (error) {
    console.log(error);
  }

  console.log(order);

  dfd.resolve();
});







