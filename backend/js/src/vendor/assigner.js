/**
 * IFrame для привязки контента
 *
 * @type {Object}
 */
var assigner = {
  /**
   * @param element
   * @param inputOptions
   *  - afterAjaxSend функция вызывается после отправки данных по кнопке кнопки "Выбрать"
   *  - submitUrl url куда отправить данные по нажатию кнопки "Выбрать"
   *  - iframeUrl url страница подгружаемой в iframe
   *  - updateGridId идентификатор грида который нужно обновить
   *  - addButton показывать кнопку "Выбрать"
   *  - multiSelect множественный выбор, true по умолчанию
   *  - ajaxSubmitOnChange отправлять данные по change
   *  - selectButtonClickHandler функция обработчик нажатия на кнопку "Выбрать", function(elements, options){}
   *  - afterLoad функция вызывается после загрузки контента в iframe
   *  - afterShow функция вызывается после создания попапа
   *  - afterClose функция вызывается после закрытия попапа
   *  - width ширина попапа
   *  - height высота
   *  - left
   *  - top
   *  - marginTop
   *  - marginLeft
   *  - buttons [] массив кнопок параметры:
   *      'text': 'Выделить все',
   *      'cssClass': 'btn btn-info popup_select',
   *      'onClick': new CJavaScriptExpression('function(e, element) {}')
   *      'close': true,
   *      'updateGrid': false
   */
  apply: function(element, inputOptions)
  {
    var iframeUrl = $(element).data('iframeurl') ? $(element).data('iframeurl') : inputOptions.iframeUrl;
    var submitUrl = $(element).data('submiturl');

    var options = {
      'selectButtonClickHandler' : assigner._selectButtonClickHandler,
      'submitUrl' : submitUrl
    };
    $.extend(options, inputOptions);

    assigner.open(iframeUrl, options);
  },

  /**
   * @param url
   * @param inputOptions
   */
  open: function(url, inputOptions)
  {
    var options = {
      iframeUrl : url,
      width : '',
      height : '',
      addButton : inputOptions && inputOptions.addButton,
      multiSelect : true,
      ajaxSubmitOnChange : true,
      buttons: []
    };

    $.extend(options, inputOptions);

    if( options.addButton )
    {
      options.buttons.push({
        'text': 'Выбрать',
        'cssClass': 'btn btn-primary btn-flat popup_add',
        'onClick': function(e) {
          e.preventDefault();
          if( options.selectButtonClickHandler ) {
            options.selectButtonClickHandler($('iframe').contents().find('input[type=checkbox].select'), options);
          }
        },
        'close': true,
        'updateGrid': true
      });
      options.buttons.push({
          'text': '<span>Выделить все</span><span>Снять выделение</span>',
          'cssClass': 'btn btn-primary btn-flat popup_select',
          'onClick': function(e, element) {
            e.preventDefault();
            var checkboxes = $('iframe').contents().find('input[type=checkbox].select');

            if($(element).hasClass('active')) {
              checkboxes.prop('checked', false);
            } else {
              checkboxes.prop('checked', true);
            }

            $('.popup_select').toggleClass('active');
          }
        }
      );
    }

    options.buttons.push({
      'text': 'Закрыть',
      'cssClass': 'btn btn-danger btn-flat popup_close',
      'onClick': function(e) {
        e.preventDefault();
      },
      'close': true,
      'updateGrid': true
    });

    assigner._cretePopup(options);

    $('iframe').on('load', function()
    {
      if( options.afterLoad )
        options.afterLoad();

      if( options.multiSelect == false )
      {
        $('iframe').contents().on('click', '.items .select', function()
        {
          var elements = $('iframe').contents().find('.items .select');
          if( elements.length > 1 )
          {
            elements.prop('checked', false);
            $(this).prop('checked', true);
          }
        });
      }

      if( options.ajaxSubmitOnChange == true )
      {
        $('iframe').contents().on('change', '.grid-view input.select', function() {
          var value = $(this).prop('checked') ? 1 : 0;
          var id = $(this).attr('id').match(/pk_(\d+)/)[1];

          var submitUrl = options.submitUrl ? options.submitUrl : $(this).data('submit-url');

          $.post(submitUrl, {'value' : value, 'ids' : id});
        });
      }
    });

    $('body').css('overflow', 'hidden');
    $('body > .wrapper').css('overflow', 'scroll');

    if( options.afterShow )
      options.afterShow();
  },

  /**
   * закрывает страницу привязки
   */
  close: function()
  {
    $('#saver').remove();
    $('#main-assign').remove();
    $('body').css('overflow', 'auto');
    $('body > .wrapper').css('overflow', 'auto');
  },

  _destroy : function(options) {
    if( options.afterClose )
      options.afterClose();

    assigner.close();
  },

  _selectButtonClickHandler : function(elements, options) {
    var submitUrl = options.submitUrl;
    var afterAjaxSend = options.afterAjaxSend;
    var data = {};

    $(elements).each(function(){
      var id = $(this).attr('id').match(/pk_(\d+)/)[1];
      data[id] = $(this).prop('checked');
    });

    var self = this;
    $.post(submitUrl, {'elements' : data}, function(response) {
      if( self.afterAjaxSend )
        afterAjaxSend(response);
      assigner._updateGrid(options);
    }).fail(function(xhr){ajaxUpdateError(xhr)});
  },

  _getScreenSizes : function() {
      return [$(window).width(), $(window).height(), $(document).width(), $(document).height()];
  },

  _cretePopup : function(options) {

    var ie = $.browser.ie;
    var szs = assigner._getScreenSizes();

    $('body').append('<div id="saver"></div>');
    $('#saver').css({
      'height'     : (ie ? szs[3] + 'px' : '100%'),
      'width'      : (ie ? szs[2] + 'px' : '100%'),
      'position'   : (ie ? 'absolute' : 'fixed'),
      'opacity'    : '0.20',
      'top'        : 0,
      'left'       : 0,
      'z-index'    : 1040,
      'background' : '#000000'
    }).on('click', function(){assigner.close();});

    $('body').append('<div id="main-assign" style="display:none; background-color: white;" class="SUI_editor_popup"><div id="main-assign-inner" style="position:relative; background-color: white;"></div></div>')
    $('#main-assign-inner').append('<div style="position: absolute; left: 0; top : 0; width: 100%; padding: 10px 0; text-align: right; border-top: 0; border-left: 0; border-right: 0;" class="SUI_editor_popup"><div class="col-xs-12" id="main-assign-buttons-top"></div></div>');
    $('#main-assign-inner').append('<div style="position: absolute; left: 0; bottom : 0; width: 100%; padding: 10px 0; text-align: right; border-bottom: 0; border-left: 0; border-right: 0;" class="SUI_editor_popup"><div class="col-xs-12" id="main-assign-buttons-bottom"></div></div>');

    for(var i in options.buttons)
    {
      this._appendButton(options.buttons[i], options, i);
    }

    $('#main-assign-inner').append('<iframe id="assign-frame"></iframe>');
    $('#assign-frame').attr('scrolling', 'auto');
    $('#assign-frame').attr('frameborder', '0');
    $('#assign-frame').attr('src', options.iframeUrl);
    $('#assign-frame').css({'width' : options.width ? options.width : (szs[0] - 24) + 'px', 'height' : options.height ? options.height : (szs[1] - 12 * 2 - 54 * 2) + 'px', 'margin' : '54px 0', 'z-index' : '11'});

    $('#main-assign').show();
    $('#main-assign').css({
      'width'       : options.width  ? options.width : (szs[0] - 24) + 'px',
      'height'      : options.height ? options.height: (szs[1] - 10 * 2) + 'px',
      'position'    : (ie ? 'absolute' : 'fixed'),
      'text-align'  : 'center',
      'top'         : options.top ? options.top : 10,
      'left'        : options.left ? options.left : 10,
      'margin-top'  : options.marginTop ? options.marginTop : 'auto',
      'margin-left' : options.marginLeft ? options.marginLeft : 'auto',
      'z-index'     : 2000
    });

    // Фиксим размеры при ресайзе окна
    $(window).on('resize', function() {
      if( document.getElementById('main-assign') )
      {
        var szs = assigner._getScreenSizes();

        if( !options.width )
        {
          $('#main-assign').css('width', (szs[0] - 24) + 'px');
          $('#assign-frame').css('width', (szs[0] - 24) + 'px');
        }

        if( !options.height )
        {
          $('#main-assign').css('height', (szs[1] - 24) + 'px');
          $('#assign-frame').css('height', (szs[1] - 10 * 2 - 54 * 2) + 'px');
        }
      }
    });
  },

  _appendButton: function(button, options, index) {

    var idTopButton = this._createButton(button, index, 'top', 'main-assign-buttons-top');
    var idBottomButton = this._createButton(button,  index, 'bottom', 'main-assign-buttons-bottom');

    $('#' + idTopButton + ', #' + idBottomButton).on('click', function(e) {

      var button = options.buttons[$(this).data('index')];

      button.onClick(e, this);

      if( button.close === true )
        assigner._destroy(options);
      if( button.updateGrid === true )
        assigner._updateGrid(options);

    });
  },

  _createButton: function(button, index, prefix, parentId) {
    var cssClass = button.cssClass !== undefined ? button.cssClass : '';
    var id = 'assigner' + prefix + '_'+ index;
    var html = '<a href="#" class="' + cssClass + '" id="'+id+'" data-index="' + index + '">' + button.text + '</a>&nbsp;';
    $('#' + parentId).append(html);

    return id;
  },

  _updateGrid : function(options) {
    if( options.updateGridId )
      $.fn.yiiGridView.update(options.updateGridId);
  }
}
