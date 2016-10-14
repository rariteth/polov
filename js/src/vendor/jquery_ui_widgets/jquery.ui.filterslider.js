(function() { 'use strict';

  // Helper functions
  function _ease(v, min, max, d) {
    d = d || 3.6;
    v /= max; return Math.round(
      ((max - 1) * Math.pow(v, d) + min) / 500
    ) * 500;
  }

  $.widget('argilla.filterSlider', {
    originalValues: [],

    options: {
      ajaxAction: 'getAmount',
      ajaxUrl: null,
      ajaxMethod: null,
      ranges: [1, 100000, 1, 100000, 100],
      controls: {
        minInput: '#filter-price-min',
        maxInput: '#filter-price-max',
        tooltip: '#filter-price-tooltip',
        tooltipButton: '#filter-tooltip-button',
        tooltipCounter: '#filter-tooltip-counter',
        filterButton: '#filter-submit'
      },
      keyPressDelay: 600,
      tooltipDelay: 3000,
      ajaxSubmit: true,
      timers: {},
      notSubmitClass: 'js-not-submit-on-change'
    },

    submit: function() {
      var widget = this;
      var input = widget.element.siblings('input:hidden');
      input.val(input.data('value'));
      var form = widget.element.siblings('input:hidden').closest('form');
      form.submit();
    },

    _create: function() {
      var options = this.options;
      var widget = this;

      for (var i in options.controls) {
        if (options.controls.hasOwnProperty(i)) {
          options.controls[i] = $(options.controls[i]);
        }
      }

      this.element.slider({
        range: true,
        step: (this.options.ranges[4] === undefined ? 1 : this.options.ranges[4]),
        min: this.options.ranges[0],
        max: this.options.ranges[1],
        values: [this.options.ranges[2], this.options.ranges[3]],
        slide: function(event, ui) {
          $.proxy(widget._slide(ui), widget)
        },
        stop: function(event, ui) {
          $.proxy(widget._stopSlide(ui), widget)
        }
      });

      if (!options.controls.minInput.hasClass(options.notSubmitClass)) {
        options.controls.minInput.addClass(options.notSubmitClass);
      }

      if (!options.controls.maxInput.hasClass(options.notSubmitClass)) {
        options.controls.maxInput.addClass(options.notSubmitClass);
      }

      options.controls.tooltipButton.on('click', function(e) {
        e.preventDefault();
        widget.submit();
      });

      options.controls.filterButton.on('click', function(e) {
        e.preventDefault();
        widget.submit();
      });

      options.controls.minInput.on('change', function(e) {
        e.preventDefault();
        widget._setSliderValue();
      });

      options.controls.minInput.on('keypress', function(e) {
        if(e.which == '13') {
          e.preventDefault();
        }
      });

      options.controls.minInput.on('keyup', function(e) {
        widget._startTimer(
          'minInputKeyPress',
          function() {
            widget._setSliderValue();
          },
          widget.options.keyPressDelay
        );
      });

      options.controls.maxInput.on('change', function(e) {
        e.preventDefault();
        widget._setSliderValue();
      });

      options.controls.maxInput.on('keypress', function(e) {
        if(e.which == '13') {
          e.preventDefault();
        }
      });

      options.controls.maxInput.on('keyup', function(e) {
        widget._startTimer(
          'maxInputKeyPress',
          function() {
            widget._setSliderValue();
          },
          widget.options.keyPressDelay
        );
      });
    },

    /**
     * @param ui
     * @private
     */
    _slide: function(ui) {
      var opt = this.options;
      var min = opt.ranges[0] > 0 ? opt.ranges[0] : 1;
      var max = opt.ranges[1];

      var easeMin = _ease(ui.values[0], min, max, 3.6);
      var easeMax = _ease(ui.values[1], min, max, 3.6);

      opt.controls.minInput.val(easeMin);
      opt.controls.maxInput.val(easeMax);

      this._saveOriginalValues(ui.values, easeMin, easeMax);
    },

    _stopSlide: function() {
      var widget = this;
      var minInput = widget.options.controls.minInput;
      var maxInput = widget.options.controls.maxInput;
      var hiddenInput = widget.element.siblings('input:hidden');
      var form = hiddenInput.closest('form');

      var value = this._normalizeValue(minInput.val()) + '-' + this._normalizeValue(maxInput.val());
      var data = form.serializeArray();
      var ajaxUrl = this.options.ajaxUrl ? this.options.ajaxUrl : form.attr('action');

      for (var i in data) {
        if (data.hasOwnProperty(i)) {
          if (data[i]['name'] == hiddenInput.attr('name')) {
            data[i]['value'] = value;
          }
        }
      }

      data.push({'name': form.attr('name') + '[submit]', 'value': 'amount'});
      hiddenInput.data('value', value);

      if (typeof widget.options.ajaxMethod === 'function') {
        widget.options.ajaxMethod(data);
      }

      else {
        $.mouseLoader(true);
        $.ajax({
          url: ajaxUrl,
          data: data,
          dataType: 'json',

          success: function(response) {
            $.mouseLoader(false);
            $.proxy(widget._slideCallback(response), widget);
          },

          error: function() {
            alert("В работе фильтра водникла ошибка, поробуйте снова.");
            $.mouseLoader(false);
          }
        });
      }
    },

    _saveOriginalValues: function(values, min, max) {
      storage('session', min, values[0]);
      storage('session', max, values[1]);
    },

    _setSliderValue: function() {
      var widget = this;

      widget._stopTimer('minInputKeyPress');
      widget._stopTimer('maxInputKeyPress');

      function _getUiMinVal() {
        return _ease(widget.element.slider('values', 0), min, max);
      }

      function _getUiMaxVal() {
        return _ease(widget.element.slider('values', 1), min, max);
      }

      var min = this.options.ranges[0];
      var max = this.options.ranges[1];

      var minInpValue = this.options.controls.minInput.val();
      var maxInpValue = this.options.controls.maxInput.val();

      this.element.slider('values', 0, minInpValue);
      this.element.slider('values', 1, maxInpValue);

      if (_getUiMinVal() < minInpValue) {
        while (_getUiMinVal() < minInpValue) {
          this.element.slider('values', 0, this.element.slider('values', 0) + 500);
        }
      }

      if (_getUiMinVal() > minInpValue) {
        while (_getUiMinVal() > minInpValue) {
          this.element.slider('values', 0, this.element.slider('values', 0) - 500);
        }
      }

      if (_getUiMaxVal() < maxInpValue) {
        while (_getUiMinVal() > maxInpValue) {
          this.element.slider('values', 0, this.element.slider('values', 1) + 500);
        }
      }

      if (_getUiMaxVal() > maxInpValue) {
        while (_getUiMinVal() > maxInpValue) {
          this.element.slider('values', 0, this.element.slider('values', 1) - 500);
        }
      }



      // var min = parseInt(storage('session', minInpValue), 10) || parseInt(minInpValue, 10);
      // var max = parseInt(storage('session', maxInpValue), 10) || parseInt(maxInpValue, 10);
      //
      // if (!min || !max || isNaN(min) || isNaN(max)) return;
      //
      // this.element.slider('values', 0, min);
      // this.element.slider('values', 1, max);
    },


    /**
     * @param response
     * @private
     */
    _slideCallback: function(response) {
      var tooltip = this.options.controls.tooltip;
      var toggle = response && response['amount'] > 0;

      this.options.controls.filterButton.toggle(toggle);
      this.options.controls.tooltipButton.toggle(toggle);
      this.options.controls.tooltipCounter.html(response['amount']);

      if(tooltip.length) {
        var self = this;
        tooltip.stop(true, true).fadeIn(function() {
          self._startTimer(
            'tooltipTimer',
            function() {
              tooltip.fadeOut();
              self._stopTimer('tooltipTimer');
            },
            self.options.tooltipDelay
          );
        });
      }
    },

    _startTimer: function(timerIndex, callback, delay) {
      this._stopTimer(timerIndex);
      this.options.timers[timerIndex] = setTimeout(callback, delay);
    },

    _stopTimer: function(timerIndex) {
      if(this.options.timers[timerIndex] !== undefined) {
        clearTimeout(this.options.timers[timerIndex]);
        delete this.options.timers[timerIndex];
      }
    },

    _normalizeValue: function(value) {
      return parseFloat(value)
    },

    destroy: function() {
      $.Widget.prototype.destroy.call(this);
    }
  });
}());
