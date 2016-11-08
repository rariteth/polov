<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property FController $owner
 */
class PurchaseRentBehavior extends CBehavior
{
  /**
   * Форма аренды товара. Аналогична форме быстрого заказа
   * @var
   */
  public $form;

  public function renderRentPopup()
  {
    $form = $this->getRentForm();
    return $this->owner->renderPartial('//popups/_rent', ['form' => $form]);
  }

  public function getRentForm()
  {
    if( $this->form === null )
    {
      $config = [
        'name' => 'Order',
        'id' => 'rent-form',
        'class' => 'form two-columns-form rent-form',
        'elements' => [
          'name' => ['type' => 'text'],
          'phone' => ['type' => 'tel', 'class' => 'inp js-autofocus-inp'],
          'email' => ['type' => 'text'],
          'comment' => [
            'type' => 'hidden',
            'value' => 'Заявка на аренду товара',
          ],
        ],
        'buttons' => [
          CHtml::button('Оформить заявку', ['class' => 'btn green-btn h33btn p12btn s18 medium uppercase btn-submit js-rent-form-submit'])
        ],
      ];

      $this->form = new FForm($config, new Order('fastOrder'));
      $this->form->action = Yii::app()->createUrl('basket/fastOrder');
      $this->registerDependencyScript();
    }

    return $this->form;
  }

  public function registerDependencyScript()
  {
    $js = <<<JS

    // https://gist.github.com/iocast/5648701
    (function($){
        $.fn.nano = function(data) {
            return $('<div>').append(this.clone()).html().replace(/\{([\w\.]*)\}/g, function (str, key) {
                var keys = key.split("."), value = data[keys.shift()];
                $.each(keys, function () { value = value[this]; });
                return (value === null || value === undefined) ? "" : value;
            });
        };
    })(jQuery);

    $('body').on('click', '.js-rent-button', function(e) {
      e.preventDefault();
      var target = $('#popup-rent');
      var data = $(this).data();

      var template = $(target).find('.popup-body-template').html();
      $(target).find('.popup-body').html($(template).nano(data));

      var showFastOrderPopup = function() {
        $.overlayLoader(true, {
          node: target,
          onShow: function() {
            setTimeout(function() {
              target.find('.autofocus-inp').focus();
            }, 300);
          }
        });
      }

      var parentPopup = $(this).closest('.popup');
      if( parentPopup.size() ) {
        debugger;
        $.overlayLoader(false, {node : parentPopup});
        setTimeout(function(){
          showFastOrderPopup();
        }, 300);
       } else {
        showFastOrderPopup();
      }
      $(target).find('.btn-submit').data($(this).data());
    });

    $('body').on('click', '.js-rent-form-submit', function(e){
      e.preventDefault();

      var form = $('#rent-form');

      $.ajax({
        type: 'POST',
        url: form.attr('action'),
        dataType: 'json',
        data: $.param({action: 'fastOrder', basket: $(this).data()}) + '&' + form.serialize(),
        success: function(resp) {
          checkResponse(resp, form);
        }
      });
    });
JS;

    Yii::app()->clientScript->registerScript('rent-popup', $js);
  }
}