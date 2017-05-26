/**
 * Created by dev on 26.05.17.
 *
 * example:
 * $.fn.argilla.getElementByName('test[1]');
 *
 */
;(function($) {

  $.fn.argilla = function() {
    return this;
  };

  $.fn.argilla.getElementByName = function(name) {
    return this.getElementByNameAndValue(name);
  };

  $.fn.argilla.getElementByNameAndValue = function(name, value) {
    var normalizedName = name.replace('[', '\\[').replace(']', '\\]');
    if( value === undefined )
      return $('[name=' + normalizedName + '][type!=hidden]');
    return $('[name=' + normalizedName  + '][type!=hidden][value=' + value + ']');
  };

})(jQuery);