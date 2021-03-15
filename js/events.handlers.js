// data-event="click" data-event-name="clicktel"

argilla.event.attachEventHandler('load.page', function(data) {

  switch (data.route) {
    case "order/thirdStep": //  3-й шаг корзины
      yaReachGoal('smart_checkout');
      break;
  }

});

function yaReachGoal(name) {
  console.log('ya goal ' + name);
  //ym(24637505, 'reachGoal', name);
}
function gaReachGoal(action, type, desc, name) {
  console.log('ga ' + action + type + desc + name);
  //ga(action, type, desc, name)
}

ga('send', 'event', 'Отправка формы', 'callsend')

argilla.event.attachEventHandler('click', function(eventName) {
  if( typeof eventName === 'number')
    return;

  switch (eventName) {

    /*
        case "clickService12": // Укладка напольных покрытий
          yaReachGoal('clickukladka');
          break;

        case "clickService13": // Монтаж террасной доски, ступеней, ограждений из ДПК
          yaReachGoal('montaz');
          break;

        case "clickService14": // Просчет материалов для обустройства террасы
          yaReachGoal('proschetter');
          break;

        case "clickService15": // Выезд менеджера с образцами
          yaReachGoal('mngobraz');
          break;

        case "clickService16": // Услуги дизайнера
          yaReachGoal('usldiz');
          break;

        case "clickService17": // Доставка напольных покрытий
          yaReachGoal('dostnapp');
          break;*/

    default:
      yaReachGoal(eventName);

/*      if (eventName.match(/clickService\d+/)) {
        yaReachGoal(eventName);
      }*/

  }
});

argilla.event.attachEventHandler('response.success', function(data) {

  if (data.form == "Question" && data.route == "info") // успешная отправка формы с info страниц
  {
    yaReachGoal('senduslugi');
    gaReachGoal('send', 'event', 'Отправка формы', 'senduslugi');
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




