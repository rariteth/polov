/**
 * Created by tatarinov on 22.12.16.
 */
;(function($, undefined) {
  'use strict';

  var pluginName = 'argillaProcessDispatcher';
  var pluginData = 'jquery_plugin_' + pluginName;
  var pluginDefaults = {
    url: '/backend/processDispatcher',
    updateInterval: 5000,
    debug: false,
    updateCallback: function() {},
    delayBeforeStart: 500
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
      this.processList = this._findProcessesOnPage(this.element);
      self = this;

      setTimeout(function() {
        self._refreshProcessInfo(self);
      }, this.config.delayBeforeStart);

    },

    _refreshProcessInfo: function(self) {
      $.post(self.config.url, function (data) {self._checkRunningProcess(data, self.processList, self);}, 'json');
    },

    _checkRunningProcess: function(data, processList, self) {

      var runningProcess = [];
      for(var process in data)
      {
        if( !data.hasOwnProperty(process) )
          continue;

        if( !$.inArray(process, processList) )
          continue;

        if( data[process].status === "running" )
          runningProcess.push(process);

        self._refreshWidgetData(process, data)
      }

      if( runningProcess.length > 0 ) {
        self._debugMessage('Some process running');
        self._startTimer()
      }
      else {
        self._stopTimer()
      }
    },

    _startTimer: function() {
      var self = this;
      if( this.timer !== null )
        return;

      this._debugMessage('start timer with interval ' + this.config.updateInterval);

      this.timer = setInterval(function() {

        self._debugMessage('rise timer event');
        self._refreshProcessInfo(self);

      }, this.config.updateInterval);
    },

    _stopTimer: function() {
      clearInterval(this.timer);
      this.timer = null;
    },

    _findProcessesOnPage: function(element) {
      var cssClass = element.attr('class');
      var processList = [];
      $('.' + cssClass).each(function() {
        processList.push($(this).data['process']);
      });

      return processList;
    },

    _refreshWidgetData: function(process, data) {
      var selector = '[data-process='+ process.replace(/\./g, '\\.') + ']';
      var element = $(selector);
      var processInfo = data[process];
      var dependedBlock = $('.' + element.data('depended') );

      var progressBar = element.find('div.progress-bar');
      if( processInfo.progressValue !== null && progressBar.length > 0 )
      {
        var percent = Math.ceil((processInfo.progressValue / processInfo.progressMaxValue) * 100);
        progressBar.prop('aria-valuenow', percent);
        progressBar.css('width', percent+'%');
        element.find('.progress-label').text(percent + ' / 100 %' );
        //element.find('.process-info').text(processInfo.progressValue + ' / ' + processInfo.progressMaxValue);
      }
      else
      {
        if( processInfo.status === "running" )
          element.find('.process-info').html('<i class="fa fa-refresh fa-spin"></i>&nbsp;&nbsp;' + processInfo.textStatus);
        else
          element.find('.process-info').text(processInfo.textStatus);
      }

      if( processInfo.status === "running" )
      {
        element.show();
        dependedBlock.hide();
      }
      else if( processInfo.status === "finished"  )
      {
        element.hide();
        dependedBlock.show();
      }
      else
      {
        element.show();
        dependedBlock.show();
      }

      this.config.updateCallback(element, processInfo);
    },

    _debugMessage: function($message) {
      if(this.config.debug === true)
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