(function() {

  /**
   * storage
   *
   * @param type {String}
   * @param key {String}
   * @param value {Object|String}
   */
  window.storage = function(type, key, value) {
    if (arguments.length === 3) {
      return window[type + 'Storage'].setItem(key, value);
    }

    else if (arguments.length === 2) {
      return window[type + 'Storage'].getItem(key);
    }

    else {
      throw new Error('Expect minimum 2 arguments. Passed ' + arguments.length + ' arguments');
    }
  }
}());
