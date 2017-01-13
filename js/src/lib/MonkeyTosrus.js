
/**
 * Tosrus wrapper
 *
 * @example
 *
 *   ------------------------------------------------
 *
 *   var carousel = new MonkeyTosrus('.js-foo', {
 *     slides: { visible: 10 },
 *     buttons: {
 *       next: true
 *     }
 *   })
 *
 *   $(document).on('something', function() {
 *     carousel.refresh({ buttons: { next: false } })
 *   })
 *   
 *   ------------------------------------------------
 */

;(function($, GLOBAL) { 'use strict'

  var MonkeyTosrus = (function() {

    /**
     * MonkeyTosrus
     *
     * @param node {String} jQuery selector
     * @param config {Object} tosrus config
     * @constructor
     */
    function MonkeyTosrus(node, config) {
      this.$node = $(node)
      this.config = config
      this.tmpl = this.$node.html()
      this.init()
    }

    return MonkeyTosrus
  }())


  /**
   * init
   */
  MonkeyTosrus.prototype.init = function() {
    this.$node.find('.js-tosrus-el').tosrus(this.config)
  }


  /**
   * refresh
   *
   * @param {Object} config
   */
  MonkeyTosrus.prototype.refresh = function(config) {
    this.config = $.extend({}, this.config, config)

    this._empty(function() {
      this._refresh(this.init)
    }.bind(this))
  }


  /**
   * _empty
   *
   * @param {Function} fn - callback
   * @private
   */
  MonkeyTosrus.prototype._empty = function(fn) {
    this.$node.empty()
    return fn.call(this)
  }


  /**
   * _refresh
   *
   * @param {Function} fn - callback
   * @private
   */
  MonkeyTosrus.prototype._refresh = function(fn) {
    this.$node.html(this.tmpl)
    return fn.call(this)
  }

  GLOBAL.MonkeyTosrus = MonkeyTosrus

}(jQuery, window));

