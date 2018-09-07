import { $DOCUMENT } from '../globals';

export default class Chat {
  constructor() {
    this.$chatBody = $('.js-chat-body');
    this.$chatForm = $('.js-chat-form');

    this.MORE_MESSAGES_AJAX_URL = this.$chatBody.data('moreMessagesUrl');
    this.READ_MESSAGE_AJAX_URL = this.$chatBody.data('readMessageUrl');
    this.SEND_MESSAGE_AJAX_URL = this.$chatBody.data('sendMessageUrl');
    this.AJAX_TIMEOUT = 20000;

    this.pingTimer = null;

    this.initChat();
  }

  initChat() {
    this.webSocketStart();
    // this.$chatForm.submit((e) => {
    //   e.preventDefault();
    //   this.sendMessage();
    // });
  }

  webSocketStart() {
    if (false) {

    } else {
      this.webSocketFallbackStart();
    }
  }

  webSocketFallbackStart() {
    // обратная совместимость при отсутствии websocket
    // старт получения новых сообщений через ajax каждые 20 секунд
    this.pingTimer = setInterval(this.getUnreadMessagesAjax.bind(this), this.AJAX_TIMEOUT);
    this.getUnreadMessagesAjax();
  }

  webSocketFallbackStop() {
    // обратная совместимость при отсутствии websocket
    // стоп получения новых сообщений через ajax
    clearInterval(this.pingTimer);
  }

  getUnreadMessagesAjax() {
    // Получение непрочитанных сообщений через ajax
    $.ajax({
      url: this.MORE_MESSAGES_AJAX_URL,
      data: {},
      dataType: 'json',
      success: (data) => {
        if (data.status == 'success') {
          // перебираю все полученные сообщения
          for (let i = 0; i < data.messages.length; i++) {
            this.messageRecieved(data.messages[i]);
          }
        } else {
          console.warn(data.message);
          // ошибка, прекращаем получение сообщений
          this.webSocketFallbackStop();
        }
      },
      error: (xhr) => {
        // фатальная ошибка, прекращаем получение сообщений
        this.webSocketFallbackStop();
      }
    });
  }

  messageRecieved(data) {
    if (data.guid == '') return;
    if (
      (data.order_guid && (data.order_guid == 'all' || data.order_guid == document.order_guid)) ||
      (!data.order_guid && !document.order_guid )
    ) {
      // соообщение для этого заказа или из поиска Тарасова
      // if(event.stopPropagation) event.stopPropagation();
      if (data.reload == 1) {
        // Получили сообщение с требованием обновить страницу
        location.reload();
        return false;
      }
      // let date = new Date(data.date);
      let date = moment(data.date);
      let $msgs = this.$chatBody.find('.item-wrapper[data-guid="' + data.guid + '"]');
      // let dateData = { 'date': date.dateFormat('d.m.Y') };
      let dateData = { 'date': date.format('DD.MM.Y') };
      // let now = new Date();
      let now = moment();
      moment.locale('ru');
      if (
        // date.getFullYear() == now.getFullYear() &&
        // date.getMonth() == now.getMonth() &&
        // date.getDate() == now.getDate()
        date.year() == now.year() &&
        date.month() == now.month() &&
        date.day() == now.day()
      ) {
        dateData.datestr = 'Сегодня, ' + dateData.date;
      } else if (date.diff(now, 'days') == 1) {
        dateData.datestr = 'Вчера, ' + dateData.date;
      } else if (date.diff(now, 'days') == 2) {
        dateData.datestr = 'Позавчера, ' + dateData.date;
      } else {
        dateData.datestr = dateData.date;
      }
      data.hidemanager = 0;
      let msgHtml = this.insertMessageIntoTemplate(data);
      if ($msgs.length) {
        // сообщение существует, пропускаю
        // $($msgs[0]).replaceWith(msgHtml);
      } else {
        // это новое сообщение, добавлю его
        let inserted = false;
        let $_lastMsgElem = null;
        let $_lastlastMsgElem = null;
        let counter = 0;

        this.$chatBody.find('.item-wrapper').each(function() {
          $_lastMsgElem = $(this);
          var _time = $_lastMsgElem.data('time');
          if (data.fulltime < _time) {
            inserted = true;

            // если это входящее сообщение от того же менеджера
            if (data.manager_guid == $_lastMsgElem.data('manager') && data.type == '1') {
              $_lastMsgElem.find('.js-respondent').hide();
              data.hidemanager = 1;
              if (counter != 0) { // первое сообщение, оставляем фото менеджера
                data.hidemanagerphoto = 1;
              }
              msgHtml = this.insertMessageIntoTemplate(data);
            }
            $(msgHtml).insertBefore($_lastMsgElem);
            return false;
          }
          counter++;
          $_lastlastMsgElem = $_lastMsgElem;
        });

        if (inserted == false) {
          if (data.manager_guid == $_lastMsgElem.data('manager')) { // последнее сообщение, скрываем фото менеджера
            $_lastMsgElem.find('.js-respondent').hide();
            data.hidemanagerphoto = 1;
          }
          msgHtml = this.insertMessageIntoTemplate(data);
          $(msgHtml).insertAfter($_lastMsgElem);
        }

        let $dateBlock = this.$chatBody.find('.chat-date-section--caption[data-date="' + data.date + '"]');

        // Добавляем блок с ранее не встречающейся датой
        if (!$dateBlock.length) {
          let msgDateHtml = this.insertDateBlockTemplate({
            date: data.date,
            datestr: dateData.datestr,
            message: msgHtml
          });
          this.$chatBody.find('.item-wrapper:last').before($(msgDateHtml));
        }
      }

      // отправляю уведомление, что сообщение прочитано
      if (data.userread != '1' && data.guid) {
        this.markMessageAsReaded(data.guid);
      } else {
        console.warn('readmessage with empty guid', data);
      }

      this.$chatBody[0].scrollTop = this.$chatBody[0].scrollHeight;
    }
  }

  insertMessageIntoTemplate(data) {
    return `
      <div class="item-wrapper"
        data-guid="${data.guid}"
        data-date="${data.date}"
        data-manager="${data.manager_guid}"
      >
        <div class="chat--respondent js-respondent">
          <div class="chat--respondent-pic">
            <img src="${data.manager_photo}" alt="" />
          </div>
          ${data.manager_position}, ${data.manager_name}, доб. номер ${data.manager_phone}
        </div>
        <article class="item ${data.is_manager_message ? 'item_answer' :  'item_user-message'}">
          <div class="item--text">${data.detail}</div>
          <time class="item--time" datetime="${data.time}">${data.time}</time>
        </article>
      </div>
    `;
  }

  insertDateBlockTemplate(dataObj) {
    return `<div class="chat-date-section--caption" data-date="${dataObj.date}">${dataObj.datestr}</div>`;
  }

  markMessageAsReaded(guid) {
    if (guid == '') return;
    $.ajax({
      url: this.READ_MESSAGE_AJAX_URL,
      data: { guid: guid },
      dataType: 'json',
      async: false, // отправляем синхронно, чтобы если запросов много не вываливать сразу все
      success: function(data) {
        if (data.status == 'success') {

        } else {

        }
      },
      error: function(xhr) {

      }
    });
  }

  // sendMessage() {
  //   $.ajax({
  //     url: this.SEND_MESSAGE_AJAX_URL,
  //     data: {
  //       // Форма готова, можно пилить
  //       // В принципе это обычная FForm, она и сама может себя отлично отправлять ajax'ом
  //       // Отправку файлов надо впилить!
  //     },
  //     dataType: 'json',
  //     async: false, // отправляем синхронно, чтобы если запросов много не вываливать сразу все
  //     success: function(data) {
  //       if (data.status == 'success') {

  //       } else {

  //       }

  //       this.getUnreadMessagesAjax();
  //     },
  //     error: function(xhr) {

  //     }
  //   });
  // }
}


// Блок обмена сообщениями с websocket сервером
/*
  document.websocketconnected = false;
  $(function(){
      if(document.user.guest == 0){
          // стартуем websocket
          var ws;
          function init() {
              ws = new ReconnectingWebSocket("ws://oboi-ma.ru:9201",  null, {debug: false, reconnectInterval: 2000, maxReconnectAttempts: 2});
              ws.onopen = function() {
                  console.log("connection opened");
                  document.websocketconnected = true;
                  var data = {
                      cmd: "register",
                      guid: document.user.guid,
                      session: document.session_id
                  };
                  ws.send(JSON.stringify(data));
              };

              ws.onmessage = function(e) {
                  $(document).triggerHandler("recieve_message1c", e);
                  var data=JSON.parse(e.data);
                  if(data.type=='message') {
                      data = data.data;
                      $(document).trigger("messagerecieved", data);
                  } else if (data.type=='read') {
                      $(document).trigger("messageread", data);
                  }
                  // получаю сообщение, и генерирую событие "получено сообщение"
                  // все желающие могут подписываться и
              };

              ws.onclose = function() {
                  document.websocketconnected = false;
              };
              ws.onerror = function(e) {
                  if(ws.reconnectAttempts == ws.maxReconnectAttempts - 1) {
                      ws.close();
                      // WebSocket не работает, запускаем альтернативный метод
                      $(document).trigger("websocketfallbackstart");

                  }
                  document.websocketconnected = false;
              };
          }
          init();
      }
  });
*/
