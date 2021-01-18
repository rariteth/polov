<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 *
 * Пример использования:
 * $this->widget('SearchWidget', array(
 *   'inputOptions' => array(
 *     'class' => 'inp',
 *     'title' => 'поиск...'
 *   )
 * ));
 */
class SearchWidget extends CWidget
{
  public $name = 'text';

  public $value;

  public $url;

  public $inputOptions = array();

  public function init()
  {
    if( isset($this->inputOptions['id']) )
      $this->id = $this->inputOptions['id'];
    else
      $this->inputOptions['id'] = $this->id;

    if( !isset($this->url) )
      $this->url = Yii::app()->createUrl('search/predictive');
  }

  public function run()
  {
    $this->registerPredictiveSearchScript();
    echo CHtml::searchField($this->name, $this->value, $this->inputOptions);
  }

  private function registerPredictiveSearchScript()
  {
    $this->registerScriptAutocompletePath();

    Yii::app()->clientScript->registerScript('PredictiveSearchScript#'.$this->id, "
      $(function() {
        autocompletePatch();

        $('#".$this->id."').autocomplete({
          minLength: 2,
          delay: 300,
          search: '',
          // position: { my : 'left top+4', collision: 'flip flip' },
          appendTo: '#search-results',
          source: function(query, setData) {
             var array = [];
             $.post('".$this->url."', {'query' : query.term}, function(resp) {             
                  
               $('#".$this->id."').data('counter', resp.count);          
               $('#".$this->id."').closest('form').data('text-items', resp.itemsText);
               $('#".$this->id."').closest('form').data('text-items-labels', resp.itemsLabels);
               
               for(i in resp.items)
               {
                 array.push(resp.items[i]);
               }
               setData(array);
             }, 'json');
           
            console.log(array);
            setData(array);
          },
          select: function( event, ui ) {
            if( ui.item.url !== undefined )
              location.href = ui.item.url;
            else if(ui.item.value !== undefined)
              $('#".$this->id."').val(ui.item.value).closest('form').submit();
          },
          open: function(event, ui) {
            // $(this).autocomplete('widget').css({
            //   width: $( event.target ).outerWidth()
            // });
            // new PerfectScrollbar($(this)[0]);
          },
          response: function( event, ui ) {          
            $('#search-text-results').html('');      
                  
            var textItems = $(event.target).closest('form').data('textItems');
            var textItemsLabels = $(event.target).closest('form').data('textItemsLabels');
               
            var parentBlock = $('<div class=\"search-popup__results-list\"></div>');
            if( textItems !== undefined ) {
              $.each(textItems, function(type, items) {
                 var block = $('<div class=\"search-popup__results-group\"></div>');
                 $(block).append('<div class=\"search-popup__results-caption\">' + textItemsLabels[type] + '</div>');
                 var innerUl = $('<ul></ul>');    
                 $.each(items, function(index, item) {
                    var link = '<a href=\"' + item['url'] +'\">' + item['label'] + '</a>';
                    $(innerUl).append('<li>' + link + '</li>');                 
                 });
                 $(block).append(innerUl);
                 $(parentBlock).append(block);
              });
     
              $('#search-text-results').append(parentBlock);
            }
          }          
        });
      });
      ", SClientScript::POS_LOAD);
  }

  private function registerScriptAutocompletePath()
  {
    Yii::app()->clientScript->registerScript('ScriptAutocompletePath', "
      function autocompletePatch() {
        $.ui.autocomplete.prototype._renderItem = function (ul, item) {
          var html = '<div class=\"item__image\"><img src=\"' + item.img + '\"></div><div class=\"item__content\"><div class=\"item__caption\">' + item.label + '</div>';
          if(item.oldPrice)
            html += '<div class=\"item__old-price\">' + item.oldPrice + 'руб.</div>';
          html += '<div class=\"item__price\">' + item.price + ' руб.<span class=\"item__unit\">' + item.unit + '</span></div></div>'; 
          return $('<li>').append($('<a class=\"item\">').html(html)).appendTo(ul);
        };
        $.ui.autocomplete.prototype._renderMenu = function(ul, productItems) {
          var self = this;
          var counter = $(self.element).data('counter') || 0;
          
          if(Array.isArray(productItems) && productItems.length) {
            $.each(productItems, function(index, item) {
              self._renderItemData(ul, item);
            });
          }
          
          $(ul).prepend($('<li class=\"more-link\"><a href=\"/search/?text=' + $(self.element).val() + '\">Найдено ' + counter + ' товаров</a></li>'));

        };
      }
    ", SClientScript::POS_HEAD);
  }
}
