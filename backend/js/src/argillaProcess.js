/**
 * Created by tatarinov on 22.12.16.
 */
;(function($, undefined) {
  'use strict';

  var pluginName = 'argillaProcess';
  var pluginData = 'jquery_plugin_' + pluginName;
  var pluginDefaults = {
    url: '/backend/settings/process',
    updateInterval: 1500,
    debug: false
  };

  var Plugin = (function() {
    function Plugin(element, options) {
      this.element = $(element);
      this.config = $.extend(false, pluginDefaults, options || {});
      this.init();
    }

    return Plugin;
  }());

  $.extend(Plugin.prototype, {
    init: function() {
      this._debugMessage('init');
      this.timer = null;
      this._check(this.element);
    },

    _startTimer: function() {
      var self = this;
      if( this.timer !== null )
        return;

      this.timer = setInterval(function() {
        self._update();
      }, this.config.updateInterval);
    },

    _stopTimer: function() {
      clearInterval(this.timer);
      this.timer = null;
    },

    _check: function(element) {
      var hidden = element.data('hidden');
      var dependedBlock = $('.' + element.data('depended') );

      if( hidden ) {
        element.hide();
        dependedBlock.show();
        this._stopTimer();
      } else {
        element.show();
        dependedBlock.hide();
        this._startTimer();
      }
    },

    _changeValue: function(element, data) {
      var value = data.currentItem;

      element.children('div.ui-progressbar').progressbar( "option", "value", value);
      element.find('.process-info').text(this._createText(data));

      if( data.status == "finished" )
      {
        element.data('hidden', 1);

      }

      this._check(element);
    },

    _update: function() {
      var self = this;

      $.post(this.config.url, function(data) {

        for(var process in data)
        {
          if( !data.hasOwnProperty(process) )
            continue;

          var selector = '[data-process='+ process.replace(/\./g, '\\.') + ']';

          self._changeValue($(selector), data[process])
        }
      }, 'json');
    },

    _createText: function(data) {
      var text;
      text = data.currentItem + ' / ' + data.totalItems + ' mem('+ data.memoryUsage + ' | ' + data.peakMemoryUsage +')';
      return text;
    },

    _debugMessage: function($message) {
      if(this.config.debug == true)
        console.log($message);
    }
  });

  $.fn[pluginName] = function(options) {
    var args = arguments;

    if(options === undefined || typeof options === 'object') {
      return this.each(function() {
        if(!$.data(this, pluginData)) {
          $.data(this, pluginData, new Plugin(this, $.extend(options, $(this).data())));
        }
      });
    }
    else if(typeof options === 'string') {
      var returns;

      this.each(function() {
        var instance = $.data(this, pluginData);

        if(instance instanceof Plugin && typeof instance[options] === 'function') {
          returns = instance[options].apply(instance, Array.prototype.slice.call(args, 1));
        }
      });

      return returns !== undefined ? returns : this;
    }
  };
}(jQuery));