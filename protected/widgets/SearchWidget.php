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
            // var array = [];
            // $.post('".$this->url."', {'query' : query.term}, function(resp) {
            //   for(i in resp)
            //   {
            //     array.push({
            //       label : resp[i].label,
            //       value : resp[i].value,
            //       url : resp[i].url
            //     });
            //   }
            //   setData(array);
            // }, 'json');
            array = [
              {
                label: 'SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора',
                price: 1999,
                oldPrice: 2999,
                unit: '/м&sup2;',
                img: '/f/product-1.jpg',
                url: '/'
              },
              {
                label: 'SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора',
                price: 1999,
                oldPrice: 2999,
                unit: '/м&sup2;',
                img: '/f/product-1.jpg',
                url: '/'
              },
              {
                label: 'SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора',
                price: 1999,
                oldPrice: 2999,
                unit: '/м&sup2;',
                img: '/f/product-1.jpg',
                url: '/'
              },
              {
                label: 'SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора',
                price: 1999,
                oldPrice: 2999,
                unit: '/м&sup2;',
                img: '/f/product-1.jpg',
                url: '/'
              },
              {
                label: 'SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора',
                price: 1999,
                oldPrice: 2999,
                unit: '/м&sup2;',
                img: '/f/product-1.jpg',
                url: '/'
              },
              {
                label: 'SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора',
                price: 1999,
                oldPrice: 2999,
                unit: '/м&sup2;',
                img: '/f/product-1.jpg',
                url: '/'
              }
            ];
            setData(array);
          },
          select: function( event, ui ) {
            if( ui.item.url !== undefined )
              location.href = ui.item.url;
            else
            $('#".$this->id."').val(ui.item.value).closest('form').submit();
          },
          open: function(event, ui) {
            // $(this).autocomplete('widget').css({
            //   width: $( event.target ).outerWidth()
            // });
            // new PerfectScrollbar($(this)[0]);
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
          return $('<li>').append($('<a class=\"item\">').html(
            '<div class=\"item__image\"><img src=\"' + item.img + '\"></div><div class=\"item__content\"><div class=\"item__caption\">' + item.label + '</div><div class=\"item__old-price\">' + item.oldPrice + 'руб.</div><div class=\"item__price\">' + item.price + 'руб.<span class=\"item__unit\">' + item.unit + '</span></div></div>'
          )).appendTo(ul);
        };
        $.ui.autocomplete.prototype._renderMenu = function(ul, items) {
          var self = this;
          var counter = $(self.element).data('counter') || 0;
          $.each(items, function(index, item) {
            self._renderItemData(ul, item);
          });
          $(ul).prepend($('<li class=\"more-link\"><a href=\"/search/?text=' + $(self.element).val() + '\">Найдено ' + counter + ' товаров</a></li>'));
        };
      }
    ", SClientScript::POS_HEAD);
  }
}
