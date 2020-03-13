window.addToBasket = function(element, data, url) {
  console.log(data);

  var classAlreadyInCollection = 'already-in-basket';
  var collection = $.fn.collection('basket');

  collection.send({
    'action' : 'add',
    'element' : element,
    'data' : data,
    'url' : url,
    'afterAjaxScript' : function(element, data, action, response) {
      var elements = $.extend(
        {},
        collection.getElementsWithButtonIndex(element.data('btn-index'), '.to-basket'),
        collection.getElementsWithButtonIndex(element.data('btn-index'), '.add-through-popup-basket')
      );
      if( elements.length > 0 )
      {
        elements.each(function () {
          var e = $(this);

          if( e.hasClass(classAlreadyInCollection) )
            return;

          if( !e.hasClass(classAlreadyInCollection) )
            e.addClass(classAlreadyInCollection);

          if( e.data('do-not-add') == 0 )
            e.data('do-not-add', 1);

          if( e.data('remove-toggle') == 0 )
            e.data('remove-toggle', 1);

          if( e.data('added-text') )
            e.html(e.data('added-text'));
        });
      }
    }
  });

};
